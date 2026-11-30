<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mpls extends Model
{
    use HasFactory;

    protected $table = 'mpls';

    protected $fillable = ['judul', 'periode', 'tipe', 'link', 'dokumen', 'keterangan'];

    public function getTipeLabelAttribute(): string
    {
        return match ($this->tipe) {
            'docs' => 'Google Docs',
            'pdf' => 'PDF',
            default => 'Google Drive',
        };
    }

    public function getEmbedAttribute(): string
    {
        if ($this->tipe === 'pdf') {
            return route('mpls.file', $this->getKey(), false);
        }

        if ($this->tipe === 'docs' && preg_match('#https://docs\.google\.com/(document|spreadsheets|presentation)/d/([a-zA-Z0-9_-]+)#', $this->link ?? '', $matches)) {
            return "https://docs.google.com/{$matches[1]}/d/{$matches[2]}/preview";
        }

        return $this->link ?? '';
    }
}
