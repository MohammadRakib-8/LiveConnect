<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Group extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
    ];

    // Automatically updates the Group's updated_at when a message is added
    protected $touches = ['messages'];

    public function users()
    {
        return $this->belongsToMany(User::class, 'group_user', 'group_id', 'user_id');
    }

    public function messages()
    {
        return $this->hasMany(GroupMessage::class);
    }

    
// public function unreadGroupMessagesCount(){
//     return $unreadCount=GroupMessage::where('group_id',$this->id)
//     ->where('receiver_id',auth()->id())
//     ->whereNull('read_at')
//     ->count();
// }
}