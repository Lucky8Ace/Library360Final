<?php

namespace App\Models;
use App\Http\Controllers\PatronController;
use MongoDB\Laravel\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Jenssegers\Mongodb\Eloquent\Model;


class Magazine extends Authenticatable
{
      use HasFactory;

    protected $fillable = [
        'magazine_id',
        'control_number',
        'control_number_identifier',
        'transaction_datetime',
        'leader',
        'fixed_length_data',
        'record_type',
        'bib_level',
        'record_status',
        'type_of_serial',
        'encoding_level',
        'cataloging_form',
        'pub_country',
        'pub_date',
        'frequency',
        'regularity',
        'form_of_item',
        'isbn',
        'issn',
        'cataloging_source',
        'language_code',
        'classification_number',
        'local_call_number',
        'key_title',
        'variant_titles',
        'main_entry',
        'title_statement',
        'remainder_title',
        'statement_of_responsibility',
        'publication_info',
        'physical_description',
        'current_frequency',
        'former_frequency',
        'numbering',
        'illustrations',
        'content_type',
        'media_type',
        'carrier_type',
        'summary',
        'general_notes',
        'numbering_peculiarities',
        'issuing_body',
        'source_description',
        'staff_notes',
        'personal_name',
        'corporate_name',
        'topical_subject',
        'geographic_subject',
        'additional_subjects',
        'genre_form',
        'added_entry_personal',
        'added_entry_corporate',
        'other_edition',
        'preceding_entry',
        'succeeding_entry',
        'volume_number',
        'issue_number',
        'issue_date',
        'season',
        'barcode',
        'price',
        'location',
        'enumeration',
        'item_info',
        'accession_number',
    ];
}
