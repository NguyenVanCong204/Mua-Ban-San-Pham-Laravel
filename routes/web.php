<?php

use App\Http\Controllers\Admin\BlogsController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CountryController;
use App\Http\Controllers\Admin\DashboardControlle;
use App\Http\Controllers\Admin\HistoryController;
use App\Http\Controllers\Admin\ListUserController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\ProfileControlle;
use App\Http\Controllers\CauthuController;
use App\Http\Controllers\DemoController;
use App\Http\Controllers\Member\AccountController;
use App\Http\Controllers\Member\BlogController;
use App\Http\Controllers\Member\CheckoutController;
use App\Http\Controllers\Member\HeaderController;
use App\Http\Controllers\Member\HomeProductController;
use App\Http\Controllers\Member\LoginController;
use App\Http\Controllers\Member\MailController;
use App\Http\Controllers\Member\ProductController;
use App\Http\Controllers\Member\RegisterController;
use App\Http\Controllers\TestController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Route::group([
//     'middleware'=>['admin']
// ],function(){
    Route::get('/', function () {
        return view('welcome');
    });
    // Route::get('/demo', [DemoController::class,'index']);
    Route::get('/demo', [TestController::class,'list']);
    Route::get('/demoinsert', [TestController::class,'insertData']);

    // Route::get('/cart', function(){
    // return view('cart');
    // });

    // Route::get('/my-product', function(){
    // return view('my-product');
    // });

    // Route::get('/cauthu', [CauthuController::class,'index']);
    // Route::post('/cauthu/insert', [CauthuController::class,'insertData'])->name('cauthu.insert');
    
    // Route::get('/editcauthu/{id}', [CauthuController::class,'listFirtCauthu'])->name('cauthu.edit');
    // Route::post('/updatecauthu/{id}', [CauthuController::class,'EditCauthu'])->name('cauthu.update');
    // Route::delete('/deletecauthu/{id}', [CauthuController::class,'DeleteCauThu'])->name('cauthu.delete');
    // Route::get('/listcauthu', [CauthuController::class,'listCauthu'])->name('cauthu.listcauthu');

    Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
    Route::get('/login', [DemoController::class,'GetLogin']);
    Route::post('/login', [DemoController::class,'PostLogin']);

    Auth::routes();

    Route::group(['middleware'=>['admin']],function(){
        Route::get('/admin/dashboard', [DashboardControlle::class,'index']);
        Route::get('/admin/err', function () {
            return view('admin.layout.error-404');
        });

        Route::get('/admin/profile', [ProfileControlle::class,'index']);
        Route::post('/admin/profile', [ProfileControlle::class,'UpdateUser']);

        Route::get('/admin/country', [CountryController::class,'index'])->name('admin.country');
        Route::get('/admin/addcountry', [CountryController::class,'AddCountry'])->name('admin.addcountry');
        Route::post('/admin/addcountry', [CountryController::class,'InsertCountry'])->name('admin.insertcountry');

        Route::get('/admin/updatecountry/{id}', [CountryController::class,'ViewUpdateCountry'])->name('admin.updatecountry');
        Route::post('/admin/updatecountry/{id}', [CountryController::class,'UpdateCountry']);
    
        Route::post('/admin/deletecountry/{id}', [CountryController::class,'DeleteCountry'])->name('admin.deletecountry');

        Route::get('/admin/blogs', [BlogsController::class,'index'])->name('admin.blog');
        Route::get('/admin/addblogs', [BlogsController::class,'AddBlog']);
        Route::post('/admin/addblogs', [BlogsController::class,'InsertBLog']);
        Route::get('/admin/updateblogs/{id}', [BlogsController::class,'ViewUpdateBlogs']);
        Route::post('/admin/updateblogs/{id}', [BlogsController::class,'UpdateBlogs']);
        Route::post('/admin/deleteblogs/{id}', [BlogsController::class,'DeleteBlogs']);

        Route::get('/admin/category', [CategoryController::class,'index'])->name('admin.category');
        Route::get('/admin/brand', [BrandController::class,'index'])->name('admin.brand');

        Route::get('/admin/addbrand', [BrandController::class,'viewAddBrand'])->name('admin.addbrand');
        Route::post('/admin/addbrand', [BrandController::class,'AddBrand']);
        Route::get('/admin/updatebrand/{id}', [BrandController::class,'viewUpdateBrand'])->name('admin.viewupdatebrand');
        Route::post('/admin/updatebrand/{id}', [BrandController::class,'UpdateBrand'])->name('admin.updatebrand');
        Route::post('/admin/deletebrand/{id}', [BrandController::class,'DeleteBrand'])->name('admin.deletebrand');

        Route::get('/admin/addcategory', [CategoryController::class,'ViewAddCategory'])->name('admin.addcategory');
        Route::post('/admin/addcategory', [CategoryController::class,'AddCategory']);
        Route::get('/admin/updatecategory/{id}', [CategoryController::class,'ViewUpdateCategory'])->name('admin.viewupdatecategory');
        Route::post('/admin/updatecategory/{id}', [CategoryController::class,'UpdateCategory'])->name('admin.updatecategory');
        Route::post('/admin/deletecategory/{id}', [CategoryController::class,'DeleteCategory'])->name('admin.deletecategory');

        Route::get('/admin/listuser', [ListUserController::class,'index'])->name('admin.listuser');
        Route::get('/admin/updateuser/{id}', [ListUserController::class,'ViewUpdateUser']);
        Route::post('/admin/updateuser/{id}', [ListUserController::class,'UpdateUser']);
        Route::post('/admin/deleteuser/{id}', [ListUserController::class,'DeleteUser']);

        Route::get('/admin/listproduct', [AdminProductController::class,'index'])->name('admin.listproduct');
        Route::get('/admin/updateproduct/{id}', [AdminProductController::class,'ViewUpdateProduct'])->name('admin.updateproduct');
        Route::post('/admin/updateproduct/{id}', [AdminProductController::class,'UpdateProduct']);
        Route::post('/admin/deleteproduct/{id}', [AdminProductController::class,'DeleteProduct']);
        Route::get('/admin/searchname', [AdminProductController::class,'SearchName'])->name('admin.searchname');

        Route::get('/admin/history', [HistoryController::class,'index'])->name('admin.history');
    });
    Route::get('/index', function(){
            return view('index');
        })->name('member.index');
    Route::group(['middleware'=>['member']],function(){

        Route::get('/member/blog', [BlogController::class,'index']);
        Route::get('/member/bloglist/{id}', [BlogController::class,'ListBlog'])->name('member.bloglist');
        Route::post('/member/bloglist/rate',[BlogController::class,'rateAjax']);
        Route::post('/member/bloglist/comment',[BlogController::class,'comments'])->name('member.comment');
        Route::post('/member/bloglist/commentlevel',[BlogController::class,'comments_level'])->name('member.commentlevel');

        Route::post('/member/logout', [HeaderController::class,'index'])->name('member.logout');
   
        Route::get('/member/account', [AccountController::class,'index'])->name('member.account');
        Route::post('/member/account', [AccountController::class,'UpdateAccount']);

        Route::get('/member/account/myproduct', [ProductController::class,'index'])->name('member.myproduct');
        Route::get('/member/account/addproduct', [ProductController::class,'viewAddProduct'])->name('member.addproduct');
        Route::post('/member/account/addproduct', [ProductController::class,'AddProduct']);
        Route::get('/member/account/updateproduct/{id}', [ProductController::class,'ViewUpdateProduct'])->name('member.updateproduct');
        Route::post('/member/account/updateproduct/{id}', [ProductController::class,'UpdateProduct']);
        Route::delete('/member/account/deleteproduct/{id}', [ProductController::class,'DeleteProduct'])->name('member.deleteproduct');


    
        Route::get('/member/index',[HomeProductController::class,'index']);
        Route::get('/member/product-detail/{id}', [HomeProductController::class,'ProductDetail'])->name('member.product-detail');
        Route::post('/member/addcart', [HomeProductController::class,'AddToCart'])->name('member.addcart');
        Route::get('/member/cart',[HomeProductController::class,'ViewCart'])->name('member.cart');
        Route::post('/member/upqualty',[HomeProductController::class,'Qualty_up'])->name('member.upqualty');
        Route::post('/member/downqualty',[HomeProductController::class,'Qualty_down'])->name('member.downqualty');
        Route::get('/member/searchname',[HomeProductController::class,'searchName'])->name('member.searchname');
        Route::get('/member/searchadvance',[HomeProductController::class,'searchAdvance'])->name('member.searchadvance');
        Route::get('/member/searchprice',[HomeProductController::class,'searchPrice'])->name('member.searchprice');

        Route::get('/member/checkout',[CheckoutController::class,'index'])->name('member.checkout');
        Route::post('/member/order',[CheckoutController::class,'Order'])->name('member.order');
        Route::post('/member/registerandorder',[CheckoutController::class,'RegisterOrder'])->name('member.registerandorder');

        Route::get('/member/sendmail',[MailController::class,'index'])->name('member.sendmail');
        Route::post('/member/sendmail',[MailController::class,'index'])->name('member.sendmail');
    });

    Route::group(['middleware'=>['guest.member']],function(){
        Route::get('/member/login', [LoginController::class,'index'])->name('member.login');
        Route::post('/member/login', [LoginController::class,'Login']);
        Route::get('/member/register',[RegisterController::class,'index']);
        Route::post('/member/register',[RegisterController::class,'Register']);
        Route::get('/member/forgot-password', [LoginController::class,'ForgotPass']);
        Route::get('/member/senmailpassword', [LoginController::class,'SendForgotPass'])->name('member.sendmailpass'); 
        Route::get('/member/reset-password', [LoginController::class,'ResetPasswordView']);
        Route::post('/member/reset-password', [LoginController::class,'ResetPassword'])->name('member.resetpassword');
    });

    

