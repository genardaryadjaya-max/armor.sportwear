<?php

namespace App\Http\Controllers;

use App\Models\Badge;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BulkOrderController extends Controller
{
    /**
     * Halaman bulk order
     */
    public function index()
    {
        $products = Product::active()->with(['images' => fn($q) => $q->where('is_main', true)])->get();
        $badges   = Badge::active()->get();
        $sizes    = ['S', 'M', 'L', 'XL', 'XXL', '3XL'];

        return view('bulk-order.index', compact('products', 'badges', 'sizes'));
    }

    /**
     * Download template CSV
     */
    public function downloadTemplate(): StreamedResponse
    {
        $headers = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => 'attachment; filename="bulk-order-template.csv"',
        ];

        $callback = function () {
            $handle = fopen('php://output', 'w');

            // Header CSV
            fputcsv($handle, ['name', 'number', 'size', 'badge', 'quantity', 'note']);

            // Contoh data
            fputcsv($handle, ['GENARD', '10', 'L', 'League Badge', '1', '-']);
            fputcsv($handle, ['ARYA', '7', 'XL', 'Tournament Badge', '1', '-']);
            fputcsv($handle, ['DJAYA', '99', 'M', 'No Badge', '2', 'Jersey polos']);
            fputcsv($handle, ['', '', 'S', '', '1', 'Kosongkan name/number untuk jersey polos']);

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Preview data CSV yang diupload
     */
    public function previewCsv(Request $request)
    {
        $request->validate([
            'csv_file'   => ['required', 'file', 'mimes:csv,txt', 'max:2048'],
            'product_id' => ['required', 'exists:products,id'],
        ]);

        $product     = Product::findOrFail($request->product_id);
        $badges      = Badge::active()->get();
        $badgeNames  = $badges->pluck('id', 'name')->toArray();
        $validSizes  = ['S', 'M', 'L', 'XL', 'XXL', '3XL'];

        $file    = $request->file('csv_file');
        $rows    = array_map('str_getcsv', file($file->getRealPath()));
        $headers = array_shift($rows); // Hapus baris header

        $data   = [];
        $errors = [];

        foreach ($rows as $index => $row) {
            if (count($row) < 5) continue; // Lewati baris tidak lengkap

            $rowNum       = $index + 2; // +2 karena baris 1 adalah header
            $name         = trim($row[0] ?? '');
            $number       = trim($row[1] ?? '');
            $size         = strtoupper(trim($row[2] ?? ''));
            $badgeName    = trim($row[3] ?? '');
            $quantity     = (int) ($row[4] ?? 1);
            $note         = trim($row[5] ?? '');
            $rowErrors    = [];

            // Validasi
            if (!in_array($size, $validSizes)) {
                $rowErrors[] = "Ukuran '$size' tidak valid (S/M/L/XL/XXL/3XL).";
            }
            if ($quantity < 1) {
                $rowErrors[] = "Jumlah minimal 1.";
            }
            if ($name && !preg_match('/^[a-zA-Z\s]+$/', $name)) {
                $rowErrors[] = "Nama hanya boleh huruf dan spasi.";
            }
            if ($name && strlen($name) > 12) {
                $rowErrors[] = "Nama maksimal 12 karakter.";
            }
            if ($number && !preg_match('/^\d{1,2}$/', $number)) {
                $rowErrors[] = "Nomor hanya 1-2 digit angka.";
            }

            // Resolve badge
            $badgeId    = null;
            $badgePrice = 0;
            if ($badgeName && $badgeName !== 'No Badge' && $badgeName !== '-') {
                $badge = $badges->firstWhere('name', $badgeName);
                if (!$badge) {
                    $rowErrors[] = "Badge '$badgeName' tidak ditemukan.";
                } else {
                    $badgeId    = $badge->id;
                    $badgePrice = $badge->price;
                }
            }

            $customPrice = ($name || $number) ? $product->custom_price : 0;
            $subtotal    = ($product->base_price + $customPrice + $badgePrice) * $quantity;

            if (!empty($rowErrors)) {
                $errors[$rowNum] = $rowErrors;
            }

            $data[] = [
                'row'           => $rowNum,
                'custom_name'   => $name,
                'custom_number' => $number,
                'size'          => $size,
                'badge_id'      => $badgeId,
                'badge_name'    => $badgeName,
                'badge_price'   => $badgePrice,
                'quantity'      => $quantity,
                'custom_price'  => $customPrice,
                'subtotal'      => $subtotal,
                'note'          => $note,
                'has_error'     => !empty($rowErrors),
                'errors'        => $rowErrors,
            ];
        }

        return response()->json([
            'product'   => $product,
            'rows'      => $data,
            'errors'    => $errors,
            'has_errors'=> !empty($errors),
            'grand_total' => collect($data)->where('has_error', false)->sum('subtotal'),
        ]);
    }

    /**
     * Tambah bulk order ke cart
     */
    public function addToCart(Request $request)
    {
        $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'rows'       => ['required', 'array', 'min:1'],
        ]);

        $product = Product::findOrFail($request->product_id);

        // Dapatkan atau buat cart
        if (auth()->check()) {
            $cart = Cart::firstOrCreate(['user_id' => auth()->id()]);
        } else {
            $cart = Cart::firstOrCreate(['session_id' => session()->getId()]);
        }

        $added = 0;
        foreach ($request->rows as $row) {
            if (empty($row['size']) || ($row['quantity'] ?? 0) < 1) continue;

            $badgeId    = $row['badge_id'] ?? null;
            $badge      = $badgeId ? Badge::find($badgeId) : null;
            $badgePrice = $badge ? $badge->price : 0;
            $customName = trim($row['custom_name'] ?? '');
            $customNum  = trim($row['custom_number'] ?? '');
            $customPrice = ($customName || $customNum) ? $product->custom_price : 0;
            $quantity   = (int) $row['quantity'];
            $subtotal   = ($product->base_price + $customPrice + $badgePrice) * $quantity;

            CartItem::create([
                'cart_id'       => $cart->id,
                'product_id'    => $product->id,
                'badge_id'      => $badgeId,
                'custom_name'   => $customName ?: null,
                'custom_number' => $customNum ?: null,
                'size'          => $row['size'],
                'quantity'      => $quantity,
                'unit_price'    => $product->base_price,
                'custom_price'  => $customPrice,
                'badge_price'   => $badgePrice,
                'subtotal'      => $subtotal,
                'note'          => $row['note'] ?? null,
            ]);
            $added++;
        }

        return redirect()->route('cart.index')
            ->with('success', "{$added} item jersey berhasil ditambahkan ke cart!");
    }

    /**
     * Langsung checkout bulk order (harus login)
     */
    public function checkout(Request $request)
    {
        if (!auth()->check()) {
            return redirect()->route('login')
                ->with('error', 'Login terlebih dahulu untuk checkout.');
        }

        // Tambahkan dulu ke cart, lalu redirect ke checkout
        $this->addToCart($request);

        return redirect()->route('checkout.index');
    }
}
