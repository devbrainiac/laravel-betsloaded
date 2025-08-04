<?php

namespace App\Http\Controllers\Admin;

use App\Constants\Status;
use App\Http\Controllers\Controller;
use App\Models\Deposit;
use App\Models\Donation;
use App\Models\Gallery;
use App\Models\Membership;
use App\Models\NotificationLog;
use App\Models\Post;
use App\Models\SubscriptionPlan;
use App\Models\Transaction;
use App\Models\User;
use App\Models\UserSubscription;
use App\Models\Withdrawal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class ManageUsersController extends Controller
{

    public function allUsers()
    {
        $pageTitle = 'All Users';
        $users = $this->userData();
        $plans = SubscriptionPlan::select('id', 'name')->get();
        return view('admin.users.list', compact('pageTitle', 'users', 'plans'));
    }

    public function activeUsers()
    {
        $pageTitle = 'Active Users';
        $users = $this->userData('active');
        $plans = SubscriptionPlan::select('id', 'name')->get();
        return view('admin.users.list', compact('pageTitle', 'users', 'plans'));
    }

    public function bannedUsers()
    {
        $pageTitle = 'Banned Users';
        $users = $this->userData('banned');
        $plans = SubscriptionPlan::select('id', 'name')->get();
        return view('admin.users.list', compact('pageTitle', 'users', 'plans'));
    }


    public function usersWithBalance()
    {
        $pageTitle = 'Users with Balance';
        $users = $this->userData('withBalance');
        return view('admin.users.list', compact('pageTitle', 'users'));
    }


    protected function userData($scope = null)
    {
        if ($scope) {
            $users = User::$scope();
        } else {
            $users = User::query();
        }
        return $users->searchable(['username', 'email'])
            ->with(['subscriptions' => function ($query) {
                $query->latest('end_date')->first();
            }])
            ->withCount('subscriptions')
            ->orderBy('id', 'desc')
            ->paginate(getPaginate());
    }

    public function detail($id)
    {
        $user = User::findOrFail($id);
        $pageTitle = 'User Detail - ' . $user->username;

        $totalTransaction = Transaction::where('user_id', $user->id)->count();
    
        return view('admin.users.detail', compact('pageTitle', 'user', 'totalTransaction'));
    }


    public function update(Request $request, $id)
    {
            $request->validate([
                'name' => 'required|string|max:255',
                'username' => 'required|string|max:255|unique:users,username,' . $id,
                'email' => 'required|email|max:255|unique:users,email,' . $id,
            ]);
    
            $user = User::findOrFail($id);
            $user->update([
                'fullname' => $request->name,
                'username' => $request->username,
                'email' => $request->email,
            ]);        

        $notify[] = ['success', 'User details updated successfully'];
        return back()->withNotify($notify);
    }

    public function login($id)
    {
        Auth::loginUsingId($id);
        return to_route('user.home');
    }


    public function showNotificationSingleForm($id)
    {
        $user = User::findOrFail($id);
        $general = gs();
        if (!$general->en && !$general->sn) {
            $notify[] = ['warning', 'Notification options are disabled currently'];
            return to_route('admin.users.detail', $user->id)->withNotify($notify);
        }
        $pageTitle = 'Send Notification to ' . $user->username;
        return view('admin.users.notification_single', compact('pageTitle', 'user'));
    }

    public function sendNotificationSingle(Request $request, $id)
    {
        $request->validate([
            'message' => 'required|string',
            'subject' => 'required|string',
        ]);

        $user = User::findOrFail($id);
        notify($user, 'DEFAULT', [
            'subject' => $request->subject,
            'message' => $request->message,
        ]);
        $notify[] = ['success', 'Notification sent successfully'];
        return back()->withNotify($notify);
    }

    public function showNotificationAllForm()
    {
        $general = gs();
        if (!$general->en && !$general->sn) {
            $notify[] = ['warning', 'Notification options are disabled currently'];
            return to_route('admin.dashboard')->withNotify($notify);
        }
        $notifyToUser = User::notifyToUser();
        $users = User::active()->count();
        $pageTitle = 'Notification to Verified Users';
        return view('admin.users.notification_all', compact('pageTitle', 'users', 'notifyToUser'));
    }

    public function sendNotificationAll(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'message'                      => 'required',
            'subject'                      => 'required',
            'start'                        => 'required',
            'batch'                        => 'required',
            'being_sent_to'                => 'required',
            'user'                         => 'required_if:being_sent_to,selectedUsers',
            'number_of_top_deposited_user' => 'required_if:being_sent_to,topDepositedUsers|integer|gte:0',
            'number_of_days'               => 'required_if:being_sent_to,notLoginUsers|integer|gte:0',
        ], [
            'number_of_days.required_if'               => "Number of days field is required",
            'number_of_top_deposited_user.required_if' => "Number of top deposited user field is required",
        ]);

        if ($validator->fails()) return response()->json(['error' => $validator->errors()->all()]);

        $scope = $request->being_sent_to;
        $users = User::oldest()->active()->$scope()->skip($request->start)->limit($request->batch)->get();
        foreach ($users as $user) {
            notify($user, 'DEFAULT', [
                'subject' => $request->subject,
                'message' => $request->message,
            ]);
        }
        return response()->json([
            'total_sent' => $users->count(),
        ]);
    }

    public function list()
    {
        $query = User::active();

        if (request()->search) {
            $query->where(function ($q) {
                $q->where('email', 'like', '%' . request()->search . '%')->orWhere('username', 'like', '%' . request()->search . '%');
            });
        }
        $users = $query->orderBy('id', 'desc')->paginate(getPaginate());
        return response()->json([
            'success' => true,
            'users'   => $users,
            'more'    => $users->hasMorePages()
        ]);
    }

    public function status(Request $request, $id)
    {
        $user = User::findOrFail($id);
        if ($user->status == Status::USER_ACTIVE) {
            $request->validate([
                'reason' => 'required|string|max:255'
            ]);
            $user->status = Status::USER_BAN;
            $user->ban_reason = $request->reason;
            $notify[] = ['success', 'User banned successfully'];
        } else {
            $user->status = Status::USER_ACTIVE;
            $user->ban_reason = null;
            $notify[] = ['success', 'User unbanned successfully'];
        }
        $user->save();
        return back()->withNotify($notify);
    }

    public function disable($id)
    {
        $member = User::findOrFail($id);
        $member->account_disabled = 1;
        $member->save();

        $notify[] = ['success', 'User Account disabled successfully.'];
        return back()->withNotify($notify);
    }

    public function delete($id)
    {
        $member = User::findOrFail($id);
        $member->delete();

        $notify[] = ['success', 'User Account deleted successfully.'];
        return back()->withNotify($notify);
    }


    public function updatePassword(Request $request, $id)
    {
        $request->validate([
            'newpass' => 'required|string|min:8',
            'confirmpass' => 'required|same:newpass',
        ]);

        $user = User::findOrFail($id);
        $user->update([
            'password' => Hash::make($request->newpass),
        ]);

        $notify[] = ['success' => 'Password updated successfully'];

        return back()->withNotify($notify);
    }


    public function upgradeSubscription(Request $request, $id)
    {
        $request->validate([
            'type' => 'required|exists:subscription_plans,id',
            'datesub' => 'required|date',
        ]);

        $user = User::findOrFail($id);
        $plan = SubscriptionPlan::findOrFail($request->type);

        // Map duration string to number of days
        $durationDays = $this->getDurationInDays($plan->duration);

        // Calculate start and end dates
        $startDate = \Carbon\Carbon::parse($request->datesub);
        $endDate = $startDate->copy()->addDays($durationDays);

        UserSubscription::create([
            'user_id' => $user->id,
            'subscription_plan_id' => $plan->id,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'status' => Status::PUBLISHED,
        ]);

        $notify[] = ['success', 'Subscription upgraded successfully'];
        return back()->withNotify($notify);
    }

    /**
     * Convert duration string to number of days
     *
     * @param string $duration
     * @return int
     */
    protected function getDurationInDays($duration)
    {
        $duration = strtolower(trim($duration));
        switch ($duration) {
            case 'weekly':
                return 7;
            case 'monthly':
                return 30; 
            case 'quarterly':
                return 90;
            case 'yearly':
                return 365;
            default:
                return 7;
        }
    }
   
}
