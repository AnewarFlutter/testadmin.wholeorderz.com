<?php

namespace App\Repository;

use App\Models\Message;
use App\Models\User;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ConversationRepository
{

    private $user;
    private $message;

    public function __construct(User $user, Message $message)
    {
        // 1- je stocke tous les utilisateurs de mon system
        $this->user = $user;
        // 2- je stocke tous les messages de mon system
        $this->message = $message;
    }

    //2- Get tous les utilsateurs qui sont dans ma conversion

  public function getConversation(int $userId)
{
    $conversations = $this->user->newQuery()
        ->select('users.name','users.first_name', 'users.id', 'pictures.pictureProfil')
        ->leftJoin('pictures', 'pictures.idUser', '=', 'users.id')
        ->where('users.id', '!=', $userId)
        ->whereNotIn('users.role', [2]) // exclure les utilisateurs dont le rôle est 3
        ->whereExists(function ($query) use ($userId) {
            $query->select(DB::raw(1))
                ->from('messages')
                ->whereRaw('(messages.from_id = users.id AND messages.to_id = ?)', [$userId]);
        })
        ->get();

        foreach ($conversations as $conversation) {


            if ($conversation->pictureProfil) {
                $conversation->pictureProfil = asset("profilPicture/{$conversation->pictureProfil}");
            } else {
                $conversation->pictureProfil = null;
            }
        }


    return $conversations;
}



      public function getConversionUser(int $userId)
    {
        $conversations = $this->user->newQuery()
            ->select('users.name','users.first_name', 'users.id', 'pictures.pictureProfil')
            ->leftJoin('pictures', 'pictures.idUser', '=', 'users.id')
            ->where('users.id', '!=', $userId)
            ->whereNotIn('users.role', [1]) // exclure les utilisateurs dont le rôle est 1
            ->whereExists(function ($query) use ($userId) {
                $query->select(DB::raw(1))
                    ->from('messages')
                    ->whereRaw('(messages.from_id = users.id AND messages.to_id = ?)', [$userId]);
            })
            ->get();


       foreach ($conversations as $conversation) {


            if ($conversation->pictureProfil) {
                $conversation->pictureProfil = asset("profilPicture/{$conversation->pictureProfil}");
            } else {
                $conversation->pictureProfil = null;
            }
        }


        return $conversations;
    }

    public function createMessage(string $content, int $from, int $to)
    {
        return $this->message->newQuery()->create([
            'content' => $content,
            'from_id' => $from,
            'to_id' => $to,
            'created_at' => Carbon::now()
        ]);
    }


    public function getMessageFor($from, $to): Builder
    {
        return $this->message->newQuery()
            ->whereRaw("((from_id = $from AND to_id = $to ) OR (from_id = $to AND to_id = $from ))")
            ->orderBy('created_at', 'DESC')
            ->with([
                'from' => function ($query) {
                    return  $query->select('name','first_name', 'id');
                }
            ]);
    }


    public function unreadCount(int $userId)
    {
        return $this->message->newQuery()
            ->where('to_id', $userId)
            ->groupBy('from_id')
            ->selectRaw('from_id , COUNT(id) as count')
            ->whereRaw('read_at IS NULL')
            ->get()
            ->pluck('count', 'from_id');
    }

    public function readAllFrom(int $from ,int $to ){

        $this->message->where('from_id' , $from)->where('to_id' , $to)->update(['read_at' => Carbon::now()]);

    }
}
