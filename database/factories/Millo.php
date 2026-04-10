<!-- 
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

use App\Exports\UserExport;
use Maatwebsite\Excel\Facades\Excel;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::where('role', 'admin')->where('presence', 1)->get(); 
        return view('users.index', compact('users'));
    }

    public function operator()
    {
        // Ambil data user yang rolenya operator
        $users = User::where('role', 'operator')->where('presence', 1)->get(); 
        return view('users.operator', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('users.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'role' => 'required|string',
        ]);

        $emailPart = substr($request->email, 0, 4);
        $nextId = (User::max('id') ?? 0) + 1;
        $rawPassword = $emailPart . $nextId;

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'password' => bcrypt($rawPassword), // Hash password untuk database
        ]);
        return redirect()->route('users.index')->with('success', "User berhasil ditambahkan! Password akun ini adalah: **{$rawPassword}**");
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {

        $users = User::findOrFail($id);
        return view('users.edit', compact('users'));
        
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $id,
            'password' => 'nullable|string|min:6'
        ]);

        $users = User::findOrFail($id);
        if ($request->filled('password')) {
            $users->password = bcrypt($request->password);
            $users->is_password_updated = 1;
        }
        $users->update($request->all());

        return redirect()->route('dashboard')->with('success', 'User berhasil diperbarui!');
    }

    public function resetPassword(string $id)
    {
        $users = User::findOrFail($id);
        $emailPart = substr($users->email, 0, 4);
        $rawPassword = $emailPart . $users->id;
        $users->update([
            'password' => bcrypt($rawPassword),
            'is_password_updated' => 0,
        ]);

        return redirect()->route('users.index')->with('success', "Password berhasil direset! Password baru akun ini adalah: **{$rawPassword}**");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $users = User::findOrFail($id);
        $users->update(['presence' => 0]);
        return redirect()->route('users.index')->with('success', 'User berhasil dinonaktifkan!');
    }

    public function exportExcel()
    {
        return Excel::download(new UserExport, 'user-accounts.xlsx');
    }
}


// {
//     public function index()
//     {
//         $categories = Category::where('presence', 1)->get();        
//         return view('category.index', compact('categories'));
//     }
//     public function create()
//     {
//         return view('category.create');
//     }
//     public function store(Request $request)
//     {
//         $request->validate([
//             'name' => 'required|string|max:255',
//             'division' => 'required|string'
//         ]);

//         Category::create($request->all());

//         return redirect()->route('categories.index')->with('success', 'Kategori berhasil ditambahkan!');
//     }
//     public function show(string $id)
//     {
//     }
//     public function edit(string $id)
//     {

//         $category = Category::findOrFail($id);
//         return view('category.edit', compact('category'));
        
//     }

//     public function update(Request $request, string $id)
//     {
//         $request->validate([
//             'name' => 'required|string|max:255',
//             'division' => 'required|string'
//         ]);

//         $category = Category::findOrFail($id);
//         $category->update($request->all());

//         return redirect()->route('categories.index')->with('success', 'Kategori berhasil diperbarui!');
//     }
//     public function destroy(string $id)
//     {
//         $category = Category::findOrFail($id);
        
//         $category->update(['presence' => 0]);

//         return redirect()->route('categories.index')->with('success', 'Kategori berhasil dinonaktifkan!');
//     }
// }



{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $items = Item::with('category')->where('presence', 1)->get();      
        return view('items.index', compact('items'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::where('presence', 1)->get(); // Ambil kategori yang aktif
        return view('items.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'total' => 'required|integer|min:0'
        ]);

        \DB::transaction(function () use ($request) {
            Item::create($request->all());

            $category = Category::find($request->category_id);
            if ($category) {
                $category->increment('total_items', 1); 
                $category->increment('total_lending', 1);
            }
        });

        return redirect()->route('items.index')->with('success', 'Barang berhasil ditambahkan dan data kategori sinkron!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {

        $items = Item::findOrFail($id);
        $categories = Category::where('presence', 1)->get();

        return view('items.edit', compact('items', 'categories'));
        
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'total' => 'required|integer|min:0',
            'repair' => 'nullable|integer|min:0' // Tambahkan validasi repair
        ]);

        $item = Item::findOrFail($id);
        $item->update($request->except('repair'));

        if ($request->filled('repair') && $request->repair > 0) {
            $item->increment('repair', $request->repair);
        }

        return redirect()->route('items.index')->with('success', 'Barang berhasil diperbarui dan stok repair ditambahkan!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $items = Item::findOrFail($id);
        $items->update(['presence' => 0]);

        return redirect()->route('items.index')->with('success', 'Barang berhasil dinonaktifkan!');
    }

    public function exportExcel()
    {
        return Excel::download(new ItemsExport, 'daftar-barang-inventaris.xlsx');
    }
}


public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'role' => 'required|string',
        ]);

        $emailPart = substr($request->email, 0, 4);
        $nextId = (User::max('id') ?? 0) + 1;
        $rawPassword = $emailPart . $nextId;

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'password' => bcrypt($rawPassword), // Hash password untuk database
        ]);
        return redirect()->route('users.index')->with('success', "User berhasil ditambahkan! Password akun ini adalah: **{$rawPassword}**");
    }
public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $id,
            'password' => 'nullable|string|min:6'
        ]);

        $users = User::findOrFail($id);
        if ($request->filled('password')) {
            $users->password = bcrypt($request->password);
            $users->is_password_updated = 1;
        }
        $users->update($request->all());

        return redirect()->route('users.index')->with('success', 'User berhasil diperbarui!');
    }

    public function resetPassword(string $id)
    {
        $users = User::findOrFail($id);
        $emailPart = substr($users->email, 0, 4);
        $rawPassword = $emailPart . $users->id;
        $users->update([
            'password' => bcrypt($rawPassword),
            'is_password_updated' => 0,
        ]);

        return redirect()->route('users.index')->with('success', "Password berhasil direset! Password baru akun ini adalah: **{$rawPassword}**");
    }


// namespace App\Exports;

// use App\Models\Item;
// use Maatwebsite\Excel\Concerns\FromCollection;
// use Maatwebsite\Excel\Concerns\WithHeadings;
// use Maatwebsite\Excel\Concerns\WithMapping;

// class ItemsExport implements FromCollection, WithHeadings, WithMapping
// {
//     /**
//     * Ambil koleksi data
//     */
//     public function collection()
//     {
//         // Ambil barang yang aktif (presence 1) beserta relasi kategorinya
//         return Item::with('category')->where('presence', 1)->get();
//     }

//     /**
//     * Tentukan Judul Kolom di Excel
//     */
//     public function headings(): array
//     {
//         return [
//             'ID',
//             'Kategori',
//             'Nama Barang',
//             'Total',
//             'Dalam Perbaikan (Repair)',
//             'Last Update',
//         ];
//     }

//     /**
//     * Map data agar sesuai dengan kolom (opsional tapi disarankan)
//     */
//     public function map($item): array
//     {
//         return [
//             $item->id,
//             $item->category->name ?? 'Tanpa Kategori',
//             $item->name,
//             $item->total,
//             $item->repair ?? 0,
//             $item->updated_at,
//         ];
//     }
// }

class LendingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Memulai query dengan eager loading 'item'
        $query = Lending::with('item')->where('presence', 1);
        if ($request->has('item_id')) {
            $query->where('item_id', $request->item_id);
        }
        $lendings = $query->get();
        return view('lendings.index', compact('lendings'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $items = Item::where('presence', 1)->get(); // Ambil kategori yang aktif
        return view('lendings.create', compact('items'));
    }

    /**
     * Store a newly created resource in storage.
     */

    public function store(Request $request)
    {
        // 1. Validasi Input Dasar
        $request->validate([
            'borrower' => 'required|string|max:255',
            'items' => 'required|array|min:1',
            'items.*.item_id' => 'required|exists:items,id',
            'items.*.total' => 'required|integer|min:1',
            'description' => 'nullable|string',
        ]);

        // 2. Cek Stok Secara Manual
        $stokErrors = [];
        foreach ($request->items as $index => $itemData) {
            $item = Item::find($itemData['item_id']);
            if ($item && $item->total < $itemData['total']) {
                // Simpan pesan error ke dalam array dengan format input Laravel
                $stokErrors["items.{$index}.total"] = "Stok {$item->name} hanya sisa {$item->total}!";
            }
        }

        // 3. Jika ada error stok, lempar balik ke halaman sebelumnya
        if (!empty($stokErrors)) {
            return back()->withErrors($stokErrors)->withInput();
        }

        // 4. Jika semua oke, baru jalankan transaksi database
        DB::transaction(function () use ($request) {
            foreach ($request->items as $itemData) {
                $item = Item::findOrFail($itemData['item_id']);
                
                Lending::create([
                    'borrower' => $request->borrower,
                    'item_id' => $itemData['item_id'],
                    'total' => $itemData['total'],
                    'description' => $request->description,
                    'presence' => 1,
                ]);

                $item->increment('lending', 1);
                $item->decrement('total', $itemData['total']);
            }
        });

        return redirect()->route('lendings.index')->with('success', 'Peminjaman berhasil!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'status' => 'required|string|in:borrowed,returned',
        ]);

        $lendings = Lending::findOrFail($id);

        if ($lendings->status !== 'returned' && $request->status === 'returned') {
            $item = Item::find($lendings->item_id);
            if ($item) {
                $item->update([
                    'total' => $item->total + $lendings->total, // Tambah kembali stoknya
                    'lending' => $item->lending > 0 ? $item->lending - 1 : 0 
                ]);
            }
        }
        $lendings->update([
            'status' => $request->status,
        ]);
        return redirect()->route('lendings.index')->with('success', 'Barang Telah Kembali Dibalikan!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $lendings = Lending::findOrFail($id);
        if ($lendings->status !== 'returned') {
            $item = Item::find($lendings->item_id);
            if ($item) {
                $item->update([
                    'total' => $item->total + $lendings->total // Tambah kembali stoknya
                ]);
            }
        }
        $lendings->update(['presence' => 0]);

        return redirect()->route('lendings.index')->with('success', 'Barang berhasil dinonaktifkan!');
    }
}

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\LendingController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::fallback(function () {
    return response()->view('error404', [], 404);
});

Route::middleware('guest')->group(function () {
    Route::get('/', function () {
        return view('welcome'); 
    })->name('login');

    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // --- KHUSUS ADMIN ---
    Route::middleware('role:admin')->group(function () {
        Route::get('/users-export', [UserController::class, 'exportExcel'])->name('users.export');
        Route::get('/users-operator', [UserController::class, 'operator'])->name('users.operator');
        Route::post('/users/{id}/reset-password', [UserController::class, 'resetPassword'])->name('users.resetPassword');
        Route::resource('users', UserController::class)->except(['edit', 'update']);
        Route::resource('categories', CategoryController::class);
    });

    // --- KHUSUS OPERATOR ---
    Route::middleware('role:operator')->group(function () {
        Route::resource('lendings', LendingController::class)->except(['edit']);
    });

    // --- BISA DIAKSES KEDUANYA ---
    Route::middleware('role:admin,operator')->group(function () {
        Route::resource('items', ItemController::class);
        Route::get('/items-export', [ItemController::class, 'exportExcel'])->name('items.export');
        Route::get('/lendings', [LendingController::class, 'index'])->name('lendings.index');
        Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
        Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');        
    });
});

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class UserExport implements FromCollection, WithHeadings, WithMapping
{
    /**
    * Ambil data user yang aktif
    */
    public function collection()
    {
        return User::where('presence', 1)->get();
    }

    /**
    * Tentukan Judul Kolom (Sesuai gambar kamu)
    */
    public function headings(): array
    {
        return [
            'Name',
            'Email',
            'Password',
        ];
    }

    /**
    * Logika Mapping (Sesuai gambar kamu)
    */
    public function map($user): array
    {
        // Logika password: 4 huruf depan email + ID user
        $emailPart = substr($user->email, 0, 4);
        $defaultPassword = $emailPart . $user->id;

        return [
            $user->name,
            $user->email,
            // Jika is_password_updated bernilai 1, tampilkan teks khusus
            $user->is_password_updated 
                ? 'This account already edited the password' 
                : $defaultPassword,
        ];
    }
}


    use Illuminate\Foundation\Application;
    use Illuminate\Foundation\Configuration\Exceptions;
    use Illuminate\Foundation\Configuration\Middleware;

    return Application::configure(basePath: dirname(__DIR__))
        ->withRouting(
            web: __DIR__.'/../routes/web.php',
            commands: __DIR__.'/../routes/console.php',
            health: '/up',
        )
        ->withMiddleware(function (Middleware $middleware): void {
            $middleware->alias([
            'role' => \App\Http\Middleware\CheckRole::class,
        ]);
        })
        ->withExceptions(function (Exceptions $exceptions): void {
            $exceptions->render(function (\Illuminate\Auth\AuthenticationException $e, $request) {
                return response()->view('error404', [], 404);
            });
        })->create();


namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        // 1. Cek apakah user sudah login
        // 2. Cek apakah role user ada dalam daftar yang diizinkan
        if (!Auth::check() || !in_array(Auth::user()->role, $roles)) {
            
            // Langsung tampilkan view error404.blade.php dengan status code 404
            return response()->view('error404', [], 404);
        }

        return $next($request);
    }
}
