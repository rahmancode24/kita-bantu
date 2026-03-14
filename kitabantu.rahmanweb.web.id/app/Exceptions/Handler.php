<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\Exceptions\PostTooLargeException;
use Throwable;

class Handler extends ExceptionHandler
{
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    public function register(): void
    {
        $this->renderable(function (PostTooLargeException $e, $request) {
            return redirect()
                ->back()
                ->withInput($request->except('dokumen'))
                ->with('error', 'Ukuran file terlalu besar. Coba upload file yang lebih kecil atau naikkan limit upload di hosting.');
        });
    }
}
