<?php

namespace App\Helpers;

use App\Models\Notification;
use App\Models\Settings;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class Notify
{

    public static function system($title, $msg, $status){

        $user = Auth::user();
        Notification::create([
            'title' => $title,
            'msg' => $msg,
            'status' => $status,
            'created_by' => $user->id,
        ]);
        
    }

    public static function user($reciverId, $title, $msg, $status){

        try {
        DB::beginTransaction();
            
            $user = Auth::user();
            
            Notification::create([
                'sender_id' => $user->id,
                'receiver_id' => $reciverId,
                'title' => $title,
                'msg' => $msg,
                'status' => $status,
                'created_by' => $user->id,
            ]);

            DB::commit();

            return response()->json(['success' => true,'message' => 'Notification sent successfully!',], 200);

        } catch (\Exception $e) {
        if (DB::transactionLevel() > 0) {
            DB::rollBack();
        }
        return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 500);
    }    
    }

    public static function group(array $receiverIds, $title, $msg, $status)
{
    try {
        DB::beginTransaction();

            $user = Auth::user();
            $notifications = [];

            foreach ($receiverIds as $receiverId) {
                $notifications[] = [
                    'sender_id'   => $user->id,
                    'receiver_id' => $receiverId,
                    'title'       => $title,
                    'msg'         => $msg,
                    'status'      => $status,
                    'created_by'  => $user->id,
                ];
            }

            Notification::insert($notifications); // no return

            DB::commit();

            return true;

        } catch (\Exception $e) {
        if (DB::transactionLevel() > 0) {
            DB::rollBack();
        }
        return false;
    }    
}

    public static function all($title, $msg, $status){

        try {
        DB::beginTransaction();

                $user = Auth::user();
                $notifications = [];

                $receiverIds = User::where('status', 1)->pluck('id')->toArray();

            foreach ($receiverIds as $receiverId) {
                $notifications[] = [
                    'sender_id'   => $user->id,
                    'receiver_id' => $receiverId,
                    'title'       => $title,
                    'msg'         => $msg,
                    'status'      => $status,
                    'created_by'  => $user->id,
                ];
            }

    Notification::insert($notifications); // no return

    DB::commit();

            return response()->json(['success' => true,'message' => 'Notification sent successfully!',], 200);

        } catch (\Exception $e) {
        if (DB::transactionLevel() > 0) {
            DB::rollBack();
        }
        return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 500);
    }    

    }

    public static function read($id, $tab)
{
    try {
        DB::beginTransaction();

        $user = Auth::user();

        if ($tab === "system") {
            $notification = Notification::findOrFail($id);

            $existing = $notification->system_read
                ? explode(',', $notification->system_read)
                : [];

            // Ensure uniqueness
            $existing = array_unique($existing);

            if (!in_array($user->id, $existing)) {
                $existing[] = $user->id;
                $notification->system_read = implode(',', $existing);
                $notification->save();
            }
        }
        elseif($tab === "inbox"  ) {
                    $notification = Notification::where('id', $id)
                        ->where('receiver_id', $user->id)
                        ->firstOrFail();

                    if (!$notification->is_read) {
                        $notification->is_read = 1;
                        $notification->save();
                    }
        }
        elseif($tab === "sent"){
            return true;
        }

        DB::commit();

        return true;

            } catch (\Exception $e) {
        if (DB::transactionLevel() > 0) {
            DB::rollBack();
        }

        return false;
    }
}


    public static function reply($replyId, $title, $msg, $status){

        try {
        DB::beginTransaction();

                $user = Auth::user();

                $primaryNotification = Notification::find($replyId);

                Notification::create([
                    'sender_id' => $user->id,
                    'receiver_id' => $primaryNotification->sender_id,
                    'title' => $title,
                    'msg' => $msg,
                    'status' => $status,
                    'created_by' => $user->id,
                ]);

        DB::commit();

            return response()->json(['success' => true,'message' => 'Notification sent successfully!',], 200);

        } catch (\Exception $e) {
        if (DB::transactionLevel() > 0) {
            DB::rollBack();
        }
        return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 500);
    }        

    }


public static function getCount()
{
    $user   = Auth::user();
    $userId = $user->id;

    // ✅ System notifications count (skip cleared + read)
    $systemCount = Notification::where('sender_id', 0)
        ->where('receiver_id', 0)
        ->get()
        ->filter(function ($system) use ($userId) {
            // skip cleared
            if (!empty($system->system_clear)) {
                $clearedUsers = explode(',', $system->system_clear);
                if (in_array($userId, $clearedUsers)) {
                    return false;
                }
            }
            // skip already read
            if (!empty($system->system_read)) {
                $readUsers = explode(',', $system->system_read);
                if (in_array($userId, $readUsers)) {
                    return false;
                }
            }
            return true;
        })
        ->count();

    // ✅ User notifications count (normal)
    $userCount = Notification::where('receiver_id', $userId)
        ->where('is_read', 0)
        ->count();

    return $systemCount + $userCount;
}


public static function getPopUp()
{
    $user   = Auth::user();
    $userId = $user->id;

    // ✅ System notifications (skip cleared + read)
    $systemMsg = Notification::with(['statusInfo', 'senderInfo'])
        ->where('sender_id', 0)
        ->where('receiver_id', 0)
        ->get()
        ->filter(function ($system) use ($userId) {
            if (!empty($system->system_clear)) {
                $clearedUsers = explode(',', $system->system_clear);
                if (in_array($userId, $clearedUsers)) {
                    return false;
                }
            }
            if (!empty($system->system_read)) {
                $readUsers = explode(',', $system->system_read);
                if (in_array($userId, $readUsers)) {
                    return false;
                }
            }
            return true;
        });

    // ✅ User notifications (normal)
    $userMsg = Notification::with(['statusInfo', 'senderInfo'])
        ->where('receiver_id', $userId)
        ->where('is_read', 0)
        ->get();

    // Merge both, sort and take 5
    $notifications = $systemMsg->merge($userMsg)
        ->sortByDesc('created_at')
        ->take(5);

    // Transform into desired format
    return $notifications->map(function ($notif) {
        $created = Carbon::parse($notif->created_at);
        $now     = Carbon::now();

        if ($created->isToday()) {
            $dateText = 'Today ' . $created->format('h:i A');
        } elseif ($created->isYesterday()) {
            $dateText = 'Yesterday ' . $created->format('h:i A');
        } else {
            $diffDays = $created->diffInDays($now);
            $dateText = $diffDays . ' day' . ($diffDays > 1 ? 's' : '') . ' ago ' . $created->format('h:i A');
        }

        return [
            'sender'       => $notif->sender_id == 0
                                ? "System"
                                : ($notif->senderInfo->name ?? 'Unknown'),
            'title'        => $notif->title,
            'status'       => $notif->statusInfo->name ?? null,
            'status_color' => $notif->statusInfo->color ?? '#999',
            'created_at'   => $dateText,
            'msg' => $notif->msg,
        ];
    });
}

public static function systemRead()
{
    $today = Carbon::today()->toDateString();

    Notification::where('sender_id', 0)
        ->where('receiver_id', 0)
        ->where('is_read', 0)
        ->whereDate('created_at', '!=', $today)   // all but today
        ->update(['is_read' => 1]);
}

public static function getSystemMsg($page = 1, $perPage = 50)
{
    $settings = Settings::find(1);
    $userId = Auth::user()->id; // current user ID

    $systemMsgQuery = Notification::with(['statusInfo'])
        ->where('sender_id', 0)
        ->where('receiver_id', 0)
        ->orderBy('id','desc');

    // Filter out messages cleared by this user
    $allSystemMsg = $systemMsgQuery->get()->filter(function($system) use ($userId) {
        if (!empty($system->system_clear)) {
            $clearedUsers = explode(',', $system->system_clear);
            return !in_array($userId, $clearedUsers);
        }
        return true;
    });

    $total = $allSystemMsg->count();

    // Slice messages for the current page
    $systemMsg = $allSystemMsg->slice(($page - 1) * $perPage, $perPage);

    $data = [];
    $now = Carbon::now();

    foreach ($systemMsg as $system) {
        $created = Carbon::parse($system->created_at);

        if ($created->isToday()) {
            $dateText = 'Today ' . $created->format('h:i A');
        } elseif ($created->isYesterday()) {
            $dateText = 'Yesterday ' . $created->format('h:i A');
        } else {
            $diffDays = $created->diffInDays($now);
            $dateText = $diffDays . ' day' . ($diffDays > 1 ? 's' : '') . ' ago ' . $created->format('h:i A');
        }

        $read = 0;
        if (!empty($system->system_read)) {
            $readUsers = explode(',', $system->system_read);
            $read = in_array($userId, $readUsers) ? 1 : 0;
        }

        $data[] = [
            'id'           => $system->id,
            'sender'       => $settings->company,
            'title'        => $system->title,
            'msg'          => $system->msg,
            'status'       => $system->statusInfo->name ?? null,
            'status_color' => $system->statusInfo->color ?? '#999',
            'created_at'   => $dateText,
            'profile'      => $settings->icon_path,
            'read'         => $read,
        ];
    }

    return [
        'total' => $total,
        'messages' => $data
    ];
}

public static function getInboxMsg($page = 1, $perPage = 50)
{
    $userId = Auth::user()->id;
    $settings = Settings::find(1);

    $inboxQuery = Notification::with(['statusInfo','senderInfo'])
        ->where('receiver_id', $userId)
        ->where('clear_receiver', 0)
        ->orderBy('id','desc');

    $allInboxMsg = $inboxQuery->get();
    $total = $allInboxMsg->count();

    // Slice for current page
    $inboxMsg = $allInboxMsg->slice(($page - 1) * $perPage, $perPage);

    $data = [];
    $now = Carbon::now();

    foreach ($inboxMsg as $inbox) {
        $created = Carbon::parse($inbox->created_at);

        if ($created->isToday()) {
            $dateText = 'Today ' . $created->format('h:i A');
        } elseif ($created->isYesterday()) {
            $dateText = 'Yesterday ' . $created->format('h:i A');
        } else {
            $diffDays = $created->diffInDays($now);
            $dateText = $diffDays . ' day' . ($diffDays > 1 ? 's' : '') . ' ago ' . $created->format('h:i A');
        }

        $data[] = [
            'id'           => $inbox->id,
            'sender'       => $inbox->senderInfo->name,
            'title'        => $inbox->title,
            'msg'          => $inbox->msg,
            'status'       => $inbox->statusInfo->name ?? null,
            'status_color' => $inbox->statusInfo->color ?? '#999',
            'created_at'   => $dateText,
            'profile'      => $inbox->senderInfo->profile_image,
            'read'         => $inbox->is_read,
        ];
    }

    return [
        'total' => $total,
        'messages' => $data
    ];
}

public static function getSentMsg($page = 1, $perPage = 50) {
    $userId = Auth::user()->id;

    $sentMsgQuery = Notification::with(['statusInfo', 'receiverInfo'])
        ->where('sender_id', $userId)
        ->where('clear_sender', 0)
        ->orderBy('id', 'desc');

    $total = $sentMsgQuery->count();

    $sentMsg = $sentMsgQuery
        ->skip(($page - 1) * $perPage)
        ->take($perPage)
        ->get();

    $data = [];
    $now = Carbon::now();

    foreach ($sentMsg as $sent) {
        $created = Carbon::parse($sent->created_at);

        if ($created->isToday()) {
            $dateText = 'Today ' . $created->format('h:i A');
        } elseif ($created->isYesterday()) {
            $dateText = 'Yesterday ' . $created->format('h:i A');
        } else {
            $diffDays = $created->diffInDays($now);
            $dateText = $diffDays . ' day' . ($diffDays > 1 ? 's' : '') . ' ago ' . $created->format('h:i A');
        }

        $data[] = [
            'id'           => $sent->id,
            'sender'       => $sent->receiverInfo->name,
            'title'        => $sent->title,
            'msg'          => $sent->msg,
            'status'       => $sent->statusInfo->name ?? null,
            'status_color' => $sent->statusInfo->color ?? '#999',
            'created_at'   => $dateText,
            'profile'      => $sent->receiverInfo->profile_image,
            'read'         => 1,
        ];
    }

    return [
        'total' => $total,
        'messages' => $data
    ];
}


 public static function markRead($tab)
{
    try {
        DB::beginTransaction();

   
      $userId = Auth::user()->id;

            if ($tab == "system") {
                $items = Notification::all();

                foreach ($items as $item) {
                    $existing = $item->system_read 
                        ? explode(',', $item->system_read) 
                        : [];

                    $existing = array_unique($existing);

                    if (!in_array($userId, $existing)) {
                        $existing[] = $userId;
                        $item->system_read = implode(',', $existing);
                        $item->save();
                    }
                }
            } 
            elseif ($tab == "inbox") {
                Notification::where('receiver_id', $userId)
                    ->where('is_read', 0)
                    ->update(['is_read' => 1]);
            } 

            DB::commit();

            return true;

            } catch (\Exception $e) {
        if (DB::transactionLevel() > 0) {
            DB::rollBack();
        }

        return false;
    }
   }

   public static function clearAll($tab)
{
    try {
        DB::beginTransaction();

    $userId = Auth::user()->id;

    if ($tab == "system") {
        $items = Notification::where('sender_id', 0)->where('receiver_id', 0)->get();

        foreach ($items as $item) {
            $existing = $item->system_clear 
                ? explode(',', $item->system_clear) 
                : [];

            $existing = array_unique($existing);

            if (!in_array($userId, $existing)) {
                $existing[] = $userId;
                $item->system_clear = implode(',', $existing);
                $item->save();
            }
        }
    } 
    elseif ($tab == "inbox") {
        Notification::where('receiver_id', $userId)
            ->where('clear_receiver', 0)
            ->update(['clear_receiver' => 1]);
            self::deleteAll();
    } 
    elseif ($tab == "sent") {
        Notification::where('sender_id', $userId)
            ->where('clear_sender', 0)
            ->update(['clear_sender' => 1]);
            self::deleteAll();
    }

    DB::commit();

    return true;

    } catch (\Exception $e) {
        if (DB::transactionLevel() > 0) {
            DB::rollBack();
        }

        return false;
    }
}


   public static function delete($id, $tab){
        try {
        DB::beginTransaction();

        $user = Auth::user()->id;

    if ($tab == "system") {

        $notification = Notification::findOrFail($id);

            $existing = $notification->system_clear
                ? explode(',', $notification->system_clear)
                : [];

            // Ensure uniqueness
            $existing = array_unique($existing);

            if (!in_array($user, $existing)) {
                $existing[] = $user;
                $notification->system_clear = implode(',', $existing);
                $notification->save();
            }

    } 
    elseif ($tab == "inbox") {

        $notification = Notification::findOrFail($id);
        $notification->clear_receiver = 1;
        $notification->save();

            self::deleteAll();
    } 
    elseif ($tab == "sent") {
        $notification = Notification::findOrFail($id);
        $notification->clear_sender = 1;
        $notification->save();
            self::deleteAll();
    }


        DB::commit();

        return true;

    } catch (\Exception $e) {
        if (DB::transactionLevel() > 0) {
            DB::rollBack();
        }

        return false;
    }
    }

    public static function deleteAll()
{
    Notification::where('clear_sender', 1)
        ->where('clear_receiver', 1)
        ->delete();
}
}    