<?php

namespace App\Http\Controllers\Publics;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Publics\ContactsModel;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Lang;
use Log;
use Throwable;

class ContactsController extends Controller
{

    public function index()
    {
        return view('publics.contacts', [
            'cartProducts' => $this->products,
            'head_title' => Lang::get('seo.title_contacts'),
            'head_description' => Lang::get('seo.descr_contacts')
        ]);
    }

    public function sendMessage(Request $request)
    {
        $post = $request->all();
        $errors = array();
        if (!filter_var($post['client_email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = Lang::get('public_pages.invalid_email');
        }
        if (mb_strlen(trim((string) $post['client_message'])) == 0) {
            $errors[] = Lang::get('public_pages.too_short_message');
        }
        if (empty($errors)) {
            return $this->sendEmail($post);
        } else {
            return redirect(lang_url('contacts'))->with(['msg' => $errors, 'result' => false]);
        }
    }

    /*
     * The message is sent with the MAIL_* settings from .env
     * and is received on MAIL_FROM_ADDRESS
     */

    private function sendEmail($post)
    {
        try {
            Mail::raw($post['client_message'], function ($message) use ($post) {
                $message->to(config('mail.from.address'), config('mail.from.name'))
                        ->replyTo($post['client_email'])
                        ->subject('Message from contact form from my site');
            });
        } catch (Throwable $e) {
            Log::critical($e->getMessage());
            return redirect(lang_url('contacts'))->with(['msg' => Lang::get('public_pages.problem_message_send'), 'result' => false]);
        }
        return redirect(lang_url('contacts'))->with(['msg' => Lang::get('public_pages.message_sended'), 'result' => true]);
    }

}
