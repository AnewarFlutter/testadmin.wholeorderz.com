<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NotifFournisseur extends Mailable
{
    use Queueable, SerializesModels;
    public $commande;
    public $fournisseur;
    /**
     * Create a new message instance.
     *
     * @return void
     */


    public function __construct($commande, $fournisseur)
    {
        $this->commande = $commande;
        $this->fournisseur = $fournisseur;
    }

    /**
     * Get the message envelope.
     *
     * @return \Illuminate\Mail\Mailables\Envelope
     */
    public function build()
    {
        return $this->view('emails.Api.notification_fournisseur')
        ->with([
            'commande' => $this->commande,
            'fournisseur' => $this->fournisseur,
        ]);
    }


}
