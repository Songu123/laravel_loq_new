<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class StudentMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login.student');
        }

        // // Kiểm tra email verification và trạng thái kích hoạt tài khoản
        // if (!auth()->user()->hasVerifiedEmail()) {
        //     return redirect()->route('verification.notice')
        //         ->with('error', 'Vui lòng xác thực email trước khi tiếp tục.');
        // }

        if (!auth()->user()->isStudent()) {
            abort(403, 'Chỉ học sinh mới có thể truy cập trang này.');
        }

        if (!auth()->user()->is_active) {
            abort(403, 'Tài khoản của bạn đã bị vô hiệu hóa.');
        }

        return $next($request);
    }
}
