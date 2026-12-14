<?php

namespace App\Http\Controllers;

use App\Models\Invitation;

class PrintController extends Controller
{
    public function show(Invitation $invitation)
    {
        $invitation->load('template');
        $view = "invitation.print.{$invitation->template->slug}";

        abort_unless(view()->exists($view), 404, 'View desain belum dibuat');

        return view($view, ['c' => $invitation->content]); // $c = isi data undangan
    }
}
