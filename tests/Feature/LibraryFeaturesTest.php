<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Category;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class LibraryFeaturesTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guest_must_sign_in_to_use_library_features(): void
    {
        $book = Book::factory()->create();
        $loan = Loan::factory()->for($book)->create();

        $this->get(route('books.index'))->assertRedirect(route('login'));
        $this->get(route('dashboard'))->assertRedirect(route('login'));
        $this->get(route('loans.index'))->assertRedirect(route('login'));
        $this->post(route('loans.store', $book))->assertRedirect(route('login'));
        $this->patch(route('loans.return', $loan))->assertRedirect(route('login'));
        $this->assertDatabaseCount('loans', 1);
    }

    public function test_staff_can_borrow_and_return_and_dashboard_updates(): void
    {
        $this->travelTo(Carbon::parse('2026-12-19 10:00:00'));
        $staff = User::factory()->create(['role' => 'staff']);
        $book = Book::factory()->create(['title' => 'Library Test Book']);
        $this->actingAs($staff);

        $this->get(route('dashboard'))->assertOk()
            ->assertViewHasAll(['totalBooks' => 1, 'availableBooks' => 1, 'borrowedBooks' => 0, 'overdueBooks' => 0]);
        $this->get(route('books.show', $book))->assertOk()->assertSee('Borrow this book');

        $this->post(route('loans.store', $book), [
            'borrower_name' => 'Sample Student',
            'due_date' => '2026-12-26',
            'returned_at' => '2026-12-19 10:00:00',
            'borrowed_by' => 9999,
        ])->assertRedirect(route('books.show', $book))->assertSessionHas('success');

        $loan = Loan::sole();
        $this->assertDatabaseHas('loans', [
            'id' => $loan->id,
            'book_id' => $book->id,
            'active_book_id' => $book->id,
            'borrowed_by' => $staff->id,
            'borrower_name' => 'Sample Student',
            'book_title' => 'Library Test Book',
            'returned_at' => null,
        ]);

        $this->get(route('books.show', $book))->assertOk()->assertSee('Sample Student')->assertSee('Return book');
        $this->get(route('dashboard'))->assertOk()
            ->assertViewHasAll(['totalBooks' => 1, 'availableBooks' => 0, 'borrowedBooks' => 1, 'overdueBooks' => 0]);
        $this->get(route('loans.index', ['status' => 'active']))->assertOk()->assertSee('Sample Student');

        $this->travelTo(Carbon::parse('2026-12-20 10:00:00'));
        $this->patch(route('loans.return', $loan))->assertRedirect(route('loans.index'))->assertSessionHas('success');
        $this->assertDatabaseHas('loans', [
            'id' => $loan->id, 'active_book_id' => null,
            'returned_by' => $staff->id, 'returned_at' => '2026-12-20 10:00:00',
        ]);
        $this->get(route('loans.index', ['status' => 'returned']))->assertOk()->assertSee('Sample Student')->assertSee('Returned');
        $this->get(route('dashboard'))->assertOk()
            ->assertViewHasAll(['totalBooks' => 1, 'availableBooks' => 1, 'borrowedBooks' => 0, 'overdueBooks' => 0]);
        $this->get(route('books.show', $book))->assertOk()->assertSee('Borrow this book');

        $this->post(route('loans.store', $book), [
            'borrower_name' => 'Another Student',
            'due_date' => '2026-12-27',
        ])->assertRedirect(route('books.show', $book));
        $this->assertDatabaseCount('loans', 2);
    }

    public function test_duplicate_borrow_and_return_are_rejected(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'staff']));
        $book = Book::factory()->create();
        $loan = Loan::factory()->for($book)->create();

        $this->from(route('books.show', $book))->post(route('loans.store', $book), [
            'borrower_name' => 'Another Borrower',
            'due_date' => today()->addWeek()->toDateString(),
        ])->assertRedirect(route('books.show', $book))->assertSessionHasErrors([
            'borrower_name' => 'This book is already borrowed.',
        ]);
        $this->assertDatabaseCount('loans', 1);

        $this->patch(route('loans.return', $loan))->assertRedirect(route('loans.index'));
        $returnedAt = $loan->fresh()->returned_at->toDateTimeString();
        $this->from(route('loans.index'))->patch(route('loans.return', $loan))
            ->assertRedirect(route('loans.index'))->assertSessionHasErrors([
                'loan' => 'This loan has already been returned.',
            ]);
        $this->assertDatabaseHas('loans', ['id' => $loan->id, 'returned_at' => $returnedAt]);
    }

    public function test_overdue_tracking_excludes_books_due_today_and_returned_loans(): void
    {
        $this->travelTo(Carbon::parse('2026-12-19 10:00:00'));
        $this->actingAs(User::factory()->create(['role' => 'admin']));
        Loan::factory()->create(['borrower_name' => 'Late Borrower', 'due_date' => '2026-12-18']);
        Loan::factory()->create(['borrower_name' => 'Due Today Borrower', 'due_date' => '2026-12-19']);
        Loan::factory()->returned()->create(['borrower_name' => 'Returned Borrower', 'due_date' => '2026-12-18']);

        $this->get(route('dashboard'))->assertOk()
            ->assertViewHasAll(['totalBooks' => 3, 'availableBooks' => 1, 'borrowedBooks' => 2, 'overdueBooks' => 1]);
        $this->get(route('loans.index', ['status' => 'overdue']))->assertOk()
            ->assertSee('Late Borrower')->assertDontSee('Due Today Borrower')->assertDontSee('Returned Borrower');
        $this->get(route('books.index', ['availability' => 'overdue']))->assertOk()
            ->assertViewHas('books', fn ($books) => $books->total() === 1);
    }

    public function test_book_search_combines_category_and_availability_filters(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'staff']));
        $fiction = Category::factory()->create(['name' => 'Fiction']);
        $reference = Category::factory()->create(['name' => 'Reference']);
        Book::factory()->for($fiction)->create(['title' => 'Match Available Title', 'author' => 'Wanted Author']);
        $borrowed = Book::factory()->for($fiction)->create(['title' => 'Match Borrowed Title', 'author' => 'Wanted Author']);
        Loan::factory()->for($borrowed)->create();
        Book::factory()->for($reference)->create(['title' => 'Wrong Category Title', 'author' => 'Wanted Author']);
        Book::factory()->for($fiction)->create(['title' => 'Unrelated Title', 'author' => 'Other Person']);

        $this->get(route('books.index', [
            'search' => 'Wanted Author', 'category_id' => $fiction->id, 'availability' => 'available',
        ]))->assertOk()->assertSee('Match Available Title')
            ->assertDontSee('Match Borrowed Title')->assertDontSee('Wrong Category Title')->assertDontSee('Unrelated Title');

        $this->get(route('books.index', ['availability' => 'borrowed']))->assertOk()
            ->assertSee('Match Borrowed Title')->assertDontSee('Match Available Title');
    }

    public function test_borrow_requires_valid_name_and_due_date(): void
    {
        $this->travelTo(Carbon::parse('2026-12-19 10:00:00'));
        $this->actingAs(User::factory()->create(['role' => 'staff']));
        $book = Book::factory()->create();

        $this->post(route('loans.store', $book), [])->assertSessionHasErrors(['borrower_name', 'due_date']);
        $this->post(route('loans.store', $book), [
            'borrower_name' => 'Test Borrower', 'due_date' => '2026-12-18',
        ])->assertSessionHasErrors('due_date');
        $this->post(route('loans.store', $book), [
            'borrower_name' => str_repeat('x', 256), 'due_date' => 'invalid',
        ])->assertSessionHasErrors(['borrower_name', 'due_date']);
        $this->assertDatabaseCount('loans', 0);
    }

    public function test_only_admin_can_delete_and_active_book_must_be_returned_first(): void
    {
        $staff = User::factory()->create(['role' => 'staff']);
        $admin = User::factory()->create(['role' => 'admin']);
        $book = Book::factory()->create(['title' => 'Keep Loan History']);
        $loan = Loan::factory()->for($book)->create(['borrower_name' => 'History Borrower']);

        $this->actingAs($staff)->delete(route('books.destroy', $book))->assertForbidden();
        $this->actingAs($admin)->from(route('books.index'))->delete(route('books.destroy', $book))
            ->assertRedirect(route('books.index'))->assertSessionHasErrors([
                'book' => 'Return this book before deleting it.',
            ]);
        $this->assertModelExists($book);

        $this->patch(route('loans.return', $loan))->assertRedirect(route('loans.index'));
        $this->delete(route('books.destroy', $book))->assertRedirect(route('books.index'));
        $this->assertModelMissing($book);
        $this->assertDatabaseHas('loans', ['id' => $loan->id, 'book_id' => null, 'book_title' => 'Keep Loan History']);
        $this->get(route('loans.index', ['status' => 'returned', 'search' => 'History Borrower']))
            ->assertOk()->assertSee('Keep Loan History')->assertSee('History Borrower');
    }

    public function test_borrower_name_is_escaped_in_html(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'staff']));
        $book = Book::factory()->create();
        $name = '<script>alert("test")</script>';
        $this->post(route('loans.store', $book), [
            'borrower_name' => $name, 'due_date' => today()->addWeek()->toDateString(),
        ])->assertRedirect(route('books.show', $book));

        $this->get(route('books.show', $book))->assertOk()->assertSee($name)->assertDontSee($name, false);
        $this->get(route('loans.index'))->assertOk()->assertSee($name)->assertDontSee($name, false);
        $this->get(route('dashboard'))->assertOk()->assertSee($name)->assertDontSee($name, false);
    }
}
