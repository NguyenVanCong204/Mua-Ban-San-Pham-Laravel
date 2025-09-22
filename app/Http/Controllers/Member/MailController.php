<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Mail\MailNotify;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use PhpParser\Node\Stmt\TryCatch;

class MailController extends Controller
{
    public function index(){
        $carts = session('cart', []);
        $data=[
            'subject'=>"Combo Tutorial Mail",
            'carts'=> $carts
        ];
        try {
            Mail::to('coongcoong250604@gmail.com')->send(new MailNotify($data));
            return response()->json(['Great check your mail box']);
        } catch (\Throwable $th) {
            return response()->json(['sorry']);
        }
    }
}
