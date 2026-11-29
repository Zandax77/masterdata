<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Blud extends Model
{
    use HasFactory;

    protected $table = 'bluds';

    protected $fillable = ['periode', 'tipe', 'judul', 'link'];

    public function getTipeLabelAttribute(): string
    {
        return match ($this->tipe) {
            'docs' => 'Google Docs',
            'pdf' => 'PDF',
            default => 'Google Drive',
        };
    }

    /**
     * Konversi tautan Google Docs/Sheets/Slides ke format embed /preview
     * agar bisa tampil penuh di iframe.
     */
    public function getEmbedAttribute(): string
    {
        if ($this->tipe === 'pdf') {
            return route('blud.file', $this->getKey(), false);
        }

        if ($this->tipe === 'docs' && preg_match('#https://docs\.google\.com/(document|spreadsheets|presentation)/d/([a-zA-Z0-9_-]+)#', $this->link, $m)) {
            return "https://docs.google.com/{$m[1]}/d/{$m[2]}/preview";
        }

        return $this->link;
    }
}
