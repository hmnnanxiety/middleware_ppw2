<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Mail;
use App\Mail\SendEmail;

class SendEmailController extends Controller
{
    public function index()
    {
        $content = [
            'name' => 'Arteri
Lagu .Feast ‧ 2024',
            'subject' => 'Test Kirim Email Laravel',
            'body' => 'Setetes bahagia
Yang selalu kau cari
Mengalir berkelana
Meluncur di arteri'
        ];

        Mail::to('dimessw28@gmail.com')->send(new SendEmail($content));

        return "Email berhasil dikirim.";
    }
}