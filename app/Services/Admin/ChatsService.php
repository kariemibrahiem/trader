<?php

namespace App\Services\Admin;

use App\Services\BaseService;
use Carbon\Carbon;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ChatsService extends BaseService
{
    protected string $folder = 'content/chats';
    protected string $route = 'chatss';

    public function __construct()
    {
    }



    public function index($request)
    {
        if ($request->ajax()) {
            $conversations = DB::table('chat_conversations')
                ->leftJoin('chat_participation as p1', function ($join) {
                    $join->on('chat_conversations.id', '=', 'p1.conversation_id');
                })
                ->leftJoin('chat_participation as p2', function ($join) {
                    $join->on('chat_conversations.id', '=', 'p2.conversation_id')
                        ->whereRaw('p2.id != p1.id');
                })
                ->select(
                    'chat_conversations.id',
                    'chat_conversations.created_at',
                    'p1.messageable_id as from_id',
                    'p1.messageable_type as from_type',
                    'p2.messageable_id as to_id',
                    'p2.messageable_type as to_type'
                );

            return DataTables::of($conversations)
                ->addColumn('from_user', function ($row) {
                    if ($row->from_type && $row->from_id) {
                        $modelClass = $row->from_type;
                        if (class_exists($modelClass)) {
                            $user = $modelClass::find($row->from_id);
                            return $user ? $user->name ?? $user->id : 'N/A';
                        }
                    }
                    return 'N/A';
                })
                ->addColumn('to_user', function ($row) {
                    if ($row->to_type && $row->to_id) {
                        $modelClass = $row->to_type;
                        if (class_exists($modelClass)) {
                            $user = $modelClass::find($row->to_id);
                            return $user ? $user->name ?? $user->id : 'N/A';
                        }
                    }
                    return 'N/A';
                })
                ->editColumn("created_at" , function($row){
                    return Carbon::parse($row->created_at)->format("Y-m-d");
                })
                ->addColumn('details', function ($row) {
                    return '<a href="' . route('chat.show', $row->id) . '" class="btn btn-sm btn-primary">View</a>';
                })
                ->rawColumns(['details'])
                ->make(true);
        }

        return view($this->folder . '/index', [
            'route' => $this->route
        ]);
    }


   public function show($id)
{
    // جلب المحادثة
    $conversation = DB::table('chat_conversations')
        ->where('id', $id)
        ->first();

    if (!$conversation) {
        abort(404, 'Conversation not found');
    }

    // جلب المشاركين
    $participants = DB::table('chat_participation')
        ->where('conversation_id', $id)
        ->select('messageable_type', 'messageable_id')
        ->get()
        ->map(function ($p) {
            $name = 'N/A';
            if ($p->messageable_type && $p->messageable_id) {
                $modelClass = $p->messageable_type;
                if (class_exists($modelClass)) {
                    $user = $modelClass::find($p->messageable_id);
                    $name = $user ? ($user->name ?? $user->id) : 'N/A';
                }
            }
            return (object) [
                'messageable_type' => $p->messageable_type,
                'messageable_id' => $p->messageable_id,
                'user_name' => $name
            ];
        });

    // جلب الرسائل
    $messages = DB::table('chat_messages as m')
        ->leftJoin('chat_participation as p', 'm.participation_id', '=', 'p.id')
        ->where('m.conversation_id', $id)
        ->select('m.body', 'm.created_at', 'p.messageable_type', 'p.messageable_id')
        ->orderBy('m.created_at', 'asc')
        ->get()
        ->map(function ($m) {
            $name = 'N/A';
            if ($m->messageable_type && $m->messageable_id) {
                $modelClass = $m->messageable_type;
                if (class_exists($modelClass)) {
                    $user = $modelClass::find($m->messageable_id);
                    $name = $user ? ($user->name ?? $user->id) : 'N/A';
                }
            }
            return (object) [
                'body' => $m->body,
                'created_at' => $m->created_at,
                'messageable_type' => $m->messageable_type,
                'messageable_id' => $m->messageable_id,
                'user_name' => $name
            ];
        });

    return view($this->folder . '/partials/show', [
        'conversation' => $conversation,
        'participants' => $participants,
        'messages' => $messages,
        'route' => $this->route
    ]);
}


}