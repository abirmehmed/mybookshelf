@verbatim
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laravel Crash Course</title>
    <style>
        body { font-family: ui-monospace, SFMono-Regular, Menlo, monospace; max-width: 800px; margin: 40px auto; padding: 0 20px; line-height: 1.6; background: #0d1117; color: #c9d1d9; }
        h1 { color: #58a6ff; border-bottom: 2px solid #30363d; padding-bottom: 10px; }
        h2 { color: #7ee787; margin-top: 40px; }
        code { background: #161b22; padding: 2px 6px; border-radius: 4px; color: #ff7b72; font-size: 0.9em; }
        pre { background: #161b22; padding: 16px; border-radius: 8px; overflow-x: auto; border: 1px solid #30363d; }
        .box { background: #161b22; border: 1px solid #30363d; padding: 20px; border-radius: 8px; margin: 20px 0; }
        .lifecycle { display: flex; gap: 10px; flex-wrap: wrap; align-items: center; }
        .lifecycle span { background: #238636; color: white; padding: 4px 12px; border-radius: 4px; font-size: 0.85em; }
        .arrow { color: #8b949e; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        th, td { border: 1px solid #30363d; padding: 10px; text-align: left; }
        th { background: #161b22; color: #58a6ff; }
        .check { color: #3fb950; font-weight: bold; }
    </style>
</head>
<body>
    <h1>Laravel Crash Course</h1>
    <p style="color: #8b949e;">Terminal Edition — Built file-by-file in the shell</p>

    <div class="box">
        <h2>The Lifecycle</h2>
        <div class="lifecycle">
            <span>Browser</span>
            <span class="arrow">→</span>
            <span>Route</span>
            <span class="arrow">→</span>
            <span>Middleware</span>
            <span class="arrow">→</span>
            <span>Controller</span>
            <span class="arrow">→</span>
            <span>Model</span>
            <span class="arrow">→</span>
            <span>View</span>
            <span class="arrow">→</span>
            <span>Browser</span>
        </div>
    </div>

    <h2>1. Routes — The Doorman</h2>
    <p>File: <code>routes/web.php</code></p>
    <pre>Route::get('/books', [BookController::class, 'index']);</pre>
    <ul>
        <li><code>Route::get()</code> listens for a GET request</li>
        <li><code>/books</code> is the URL</li>
        <li>Sends it to <code>BookController@index</code></li>
    </ul>

    <h2>2. Controllers — The Worker</h2>
    <p>File: <code>app/Http/Controllers/BookController.php</code></p>
    <pre>class BookController extends Controller
{
    public function index()
    {
        $books = Book::all();
        return view('books.index', compact('books'));
    }
}</pre>
    <ul>
        <li><code>extends Controller</code> = inherits Laravel's base powers</li>
        <li><code>Book::all()</code> = talks to the database</li>
        <li><code>return view(...)</code> = sends back HTML</li>
    </ul>

    <h2>3. Views — The Painter</h2>
    <p>File: <code>resources/views/books/index.blade.php</code></p>
    <pre>@foreach($books as $book)
    &lt;p&gt;{{ $book->title }}&lt;/p&gt;
@endforeach</pre>
    <ul>
        <li><code>books.index</code> = <code>resources/views/books/index.blade.php</code></li>
        <li><code>{{ }}</code> = echo escaped output</li>
        <li><code>@foreach</code> = Blade loop syntax</li>
    </ul>

    <h2>4. Models — The Database Whisperer</h2>
    <p>File: <code>app/Models/Book.php</code></p>
    <pre>class Book extends Model
{
    protected $fillable = ['title', 'author_id'];

    public function author()
    {
        return $this->belongsTo(Author::class);
    }
}</pre>
    <ul>
        <li><code>Book::all()</code> = <code>SELECT * FROM books</code></li>
        <li><code>Book::find(1)</code> = <code>SELECT * FROM books WHERE id = 1</code></li>
        <li><code>$book->author</code> = fetches related author</li>
    </ul>

    <h2>5. Helpers (Global Shortcuts)</h2>
    <table>
        <tr><th>Helper</th><th>Long Form</th><th>Does</th></tr>
        <tr><td><code>view()</code></td><td><code>app('view')->make()</code></td><td>Loads a Blade template</td></tr>
        <tr><td><code>route()</code></td><td><code>app('url')->route()</code></td><td>Generates a URL</td></tr>
        <tr><td><code>auth()</code></td><td><code>app('auth')</code></td><td>Gets logged-in user</td></tr>
        <tr><td><code>config()</code></td><td><code>app('config')->get()</code></td><td>Reads config values</td></tr>
    </table>

    <h2>6. Dot Notation</h2>
    <table>
        <tr><th>Dot</th><th>File</th></tr>
        <tr><td><code>books.index</code></td><td><code>resources/views/books/index.blade.php</code></td></tr>
        <tr><td><code>layouts.app</code></td><td><code>resources/views/layouts/app.blade.php</code></td></tr>
    </table>

    <h2>7. compact() — PHP Shorthand</h2>
    <pre>// Long way
return view('books.index', ['books' => $books]);

// Shorthand — same result
return view('books.index', compact('books'));</pre>

    <h2>8. Middleware — The Bouncer</h2>
    <pre>Route::middleware('auth')->group(function () {
    Route::resource('books', BookController::class);
});</pre>
    <p>Checks if you're logged in before letting you in. If not, redirects to login.</p>

    <h2>9. Migrations — The Construction Crew</h2>
    <pre>Schema::create('books', function (Blueprint $table) {
    $table->id();
    $table->string('title');
    $table->timestamps(); // created_at + updated_at
});</pre>
    <pre>php artisan migrate        # Run migrations
php artisan migrate:fresh  # Drop all, recreate
php artisan migrate:rollback # Undo last batch</pre>

    <h2>10. Artisan — The Swiss Army Knife</h2>
    <pre>php artisan serve          # Start dev server
php artisan tinker         # REPL (play with PHP live)
php artisan make:model Book -mcr  # Model + Migration + Controller + Resource
php artisan route:list     # See all routes
php artisan db:seed        # Run seeders</pre>

    <div class="box" style="border-color: #58a6ff;">
        <h2 style="margin-top: 0;">Mental Model Checklist</h2>
        <p>When you visit <code>/books</code>:</p>
        <ol>
            <li><span class="check">Route</span> sees <code>/books</code> → sends to <code>BookController@index</code></li>
            <li><span class="check">Controller</span> runs <code>index()</code> → calls <code>Book::all()</code></li>
            <li><span class="check">Model</span> fetches from database → returns collection</li>
            <li><span class="check">Controller</span> passes data to <code>view('books.index', compact('books'))</code></li>
            <li><span class="check">View</span> renders HTML with Blade → sends to browser</li>
        </ol>
    </div>

    <p style="text-align: center; color: #8b949e; margin-top: 60px;">
        Built in the terminal. No GUIs. No IDEs. Just steel.
    </p>
</body>
</html>
@endverbatim
