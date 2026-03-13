<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

/**
 * BaseController - Parent class untuk semua controller
 * 
 * Menerapkan: Inheritance (semua controller extends BaseController)
 * Namespace: App\Http\Controllers
 * 
 * @package App\Http\Controllers
 * @author  InventoryPro Team
 * @version 1.0.0
 */
abstract class BaseController extends Controller
{
    use AuthorizesRequests, ValidatesRequests;

    /**
     * Pesan sukses default
     * @var array<string, string>
     */
    protected array $messages = [
        'created'  => 'Data berhasil ditambahkan.',
        'updated'  => 'Data berhasil diperbarui.',
        'deleted'  => 'Data berhasil dihapus.',
        'error'    => 'Terjadi kesalahan. Silakan coba lagi.',
        'notfound' => 'Data tidak ditemukan.',
    ];

    /**
     * Redirect dengan pesan sukses
     *
     * @param  string           $route   Nama route tujuan
     * @param  string           $message Pesan yang ditampilkan
     * @return RedirectResponse
     */
    protected function redirectSuccess(string $route, string $message): RedirectResponse
    {
        return redirect()->route($route)->with('success', $message);
    }

    /**
     * Redirect dengan pesan error
     *
     * @param  string           $route   Nama route tujuan
     * @param  string           $message Pesan error
     * @return RedirectResponse
     */
    protected function redirectError(string $route, string $message): RedirectResponse
    {
        return redirect()->route($route)->with('error', $message);
    }

    /**
     * Response JSON untuk API
     *
     * @param  mixed   $data    Data yang dikirim
     * @param  string  $message Pesan
     * @param  int     $status  HTTP status code
     * @return JsonResponse
     */
    protected function jsonResponse(mixed $data, string $message = 'Success', int $status = 200): JsonResponse
    {
        return response()->json([
            'success' => $status < 400,
            'message' => $message,
            'data'    => $data,
        ], $status);
    }
}
