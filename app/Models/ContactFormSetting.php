<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactFormSetting extends Model
{
    protected $fillable = [
        'form_title',
        'form_description',
        'name_label',
        'name_placeholder',
        'email_label',
        'email_placeholder',
        'whatsapp_label',
        'whatsapp_placeholder',
        'service_label',
        'service_placeholder',
        'message_label',
        'message_placeholder',
        'submit_button_text',
    ];
}
