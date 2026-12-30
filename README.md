## Status	ความหมาย	กรณีใช้งาน
- 200	OK	ดึงข้อมูลสำเร็จ
- 201	Created	สร้างข้อมูลสำเร็จ
- 204	No Content	สำเร็จ แต่ไม่มี Response Body
- 400	Bad Request	Request ไม่ถูกต้อง
- 401	Unauthorized	ยังไม่ได้ยืนยันตัวตน
- 403	Forbidden	ไม่มีสิทธิ์เข้าถึง
- 404	Not Found	ไม่พบข้อมูล
- 422	Unprocessable Content	Validation ไม่ผ่าน
- 500	Internal Server Error	Server เกิดข้อผิดพลาด

<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.

## Agentic Development

Laravel's predictable structure and conventions make it ideal for AI coding agents like Claude Code, Cursor, and GitHub Copilot. Install [Laravel Boost](https://laravel.com/docs/ai) to supercharge your AI workflow:

```bash
composer require laravel/boost --dev

php artisan boost:install
```

Boost provides your agent 15+ tools and skills that help agents build Laravel applications while following best practices.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).


## Token Detail
<!-- 
    $user->tokens()->delete()	
    ลบ Token ทุกอุปกรณ์

    $user->currentAccessToken()->delete()	
    ลบ Token ปัจจุบัน

    $token->delete()	
    ลบ Token Model ที่ระบุ 
-->

## Http Status
<!-- 
Status Function	
201 Register (สมัครสมาชิกสำเร็จ)	
409 Register (Email ซ้ำ)	
200 Login (Login สำเร็จ)	
401 Login (Password ผิด)	
403 Login (Account ถูกปิดใช้งาน)	
200 Logout (Logout สำเร็จ)	
404 GetUser (ไม่พบ User)
200 UpdateProfile (แก้ไขสำเร็จ)
204 DeletePost (ลบสำเร็จ)	
422 CreatePost (Validation ไม่ผ่าน)	
409 RedeemReward (Point ไม่เพียงพอ)	
401 API	(ไม่ส่ง Token)
500 API	(Server Error)
 -->

 ## API
 <!-- 
 
# Auth
api/register/{email,username,password,status_id}
api/login/{email,username,password}

# User Account
api/user
api/user/edit-email
api/user/edit-username
api/user/update-password
api/user/reset-password
api/user/email-verification

# Profile Account
api/user-profile/dashboard/{user_key}
api/user-profile/update/{full_name,birth_day,image}
api/user-profile/list-contact/{profile_id}
api/user-profile/update-contact/{profile_id}/{detail,link,icon_data}
 
  -->
