<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Education extends Model
{
    use HasFactory;
    
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'title',
        'content',
        'image',
        'video_url',
        'fun_fact'
    ];
    
    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
    
    // Jika nama tabel berbeda, tambahkan ini:
    protected $table = 'educations';
    
    /**
     * Get the formatted fun fact with emoji.
     *
     * @return string
     */
    public function getFormattedFunFactAttribute()
    {
        return '💡 ' . ($this->fun_fact ?? 'Paru-paru yang sehat membuat kita kuat beraktivitas!');
    }
    
    /**
     * Get the image URL with default if not exists.
     *
     * @return string
     */
    public function getImageUrlAttribute()
    {
        return $this->image ? $this->image : 'https://via.placeholder.com/400x300?text=Education+Image';
    }
    
    /**
     * Get the video embed URL if video_url exists.
     *
     * @return string|null
     */
    public function getVideoEmbedUrlAttribute()
    {
        if (!$this->video_url) {
            return null;
        }
        
        // Convert YouTube URL to embed URL
        if (strpos($this->video_url, 'youtube.com') !== false || strpos($this->video_url, 'youtu.be') !== false) {
            preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/)([a-zA-Z0-9_-]+)/', $this->video_url, $matches);
            if (isset($matches[1])) {
                return 'https://www.youtube.com/embed/' . $matches[1];
            }
        }
        
        return $this->video_url;
    }
    
    /**
     * Scope a query to search educations by title or content.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $search
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeSearch($query, $search)
    {
        return $query->where('title', 'like', "%{$search}%")
                     ->orWhere('content', 'like', "%{$search}%")
                     ->orWhere('fun_fact', 'like', "%{$search}%");
    }
    
    /**
     * Get the excerpt of content.
     *
     * @param int $length
     * @return string
     */
    public function getExcerptAttribute($length = 100)
    {
        return strlen($this->content) > $length 
            ? substr($this->content, 0, $length) . '...' 
            : $this->content;
    }
}