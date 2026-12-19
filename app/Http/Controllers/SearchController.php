<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Measurement;
use App\Models\Order;
use App\Models\SewingOrder;
use Illuminate\Http\Request;

/**
 * Header search: one box that finds customers, measurements, orders and sewing orders.
 * Each group is only searched when the signed-in user has that area's permission.
 */
class SearchController extends Controller
{
    private const PER_GROUP = 6;

    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        if (mb_strlen($q) < 2) {
            return response()->json(['q' => $q, 'groups' => []]);
        }

        $user = $request->user();
        $like = '%' . addcslashes($q, '%_\\') . '%';
        $digits = preg_replace('/\D+/', '', $q);
        $id = ctype_digit($q) ? (int) $q : null;

        // A customer matches on name, phone, old ID or email.
        $customerMatch = function ($query) use ($like, $digits) {
            $query->where('name', 'like', $like)
                ->orWhere('phone', 'like', $like)
                ->orWhere('customer_id', 'like', $like)
                ->orWhere('email', 'like', $like);
            if (strlen($digits) >= 4) {
                $query->orWhere('phone', 'like', '%' . $digits . '%');
            }
        };

        $groups = [];

        if ($user->can('manage-customers')) {
            $rows = Customer::query()
                ->where(function ($w) use ($customerMatch, $id) {
                    $w->where($customerMatch);
                    if ($id) {
                        $w->orWhere('id', $id);
                    }
                })
                // Exact old ID or phone first, then names that start with the words typed.
                ->orderByRaw('(customer_id = ?) desc, (phone = ?) desc, (name like ?) desc', [$q, $q, addcslashes($q, '%_\\') . '%'])
                ->orderBy('name')->limit(self::PER_GROUP)->get();

            $this->push($groups, 'Customers', 'user', $rows->map(fn ($c) => [
                'title' => $c->name ?: 'Customer #' . $c->id,
                'sub' => $this->join([$c->phone, $c->customer_id ? 'Old ID ' . $c->customer_id : null, $c->address]),
                'url' => route('customers.measurements', $c->id),
            ]));
        }

        if ($user->can('manage-measurements')) {
            $rows = Measurement::with('customer')
                ->where(function ($w) use ($customerMatch, $like, $id) {
                    $w->whereHas('customer', $customerMatch)->orWhere('type', 'like', $like);
                    if ($id) {
                        $w->orWhere('id', $id);
                    }
                })
                ->latest()->limit(self::PER_GROUP)->get();

            $this->push($groups, 'Measurements', 'scissors', $rows->map(fn ($m) => [
                'title' => ucwords(str_replace('_', ' ', (string) $m->type)) . ' · ' . ($m->customer->name ?? 'No customer'),
                'sub' => $this->join(['#' . $m->id, $m->customer->phone ?? null, optional($m->created_at)->format('d M Y')]),
                'url' => route('measurements.edit', $m->id),
            ]));
        }

        if ($user->can('manage-orders')) {
            $rows = Order::with('customer')
                ->where(function ($w) use ($customerMatch, $like, $id) {
                    $w->where('order_number', 'like', $like)->orWhereHas('customer', $customerMatch);
                    if ($id) {
                        $w->orWhere('id', $id);
                    }
                })
                ->latest()->limit(self::PER_GROUP)->get();

            $this->push($groups, 'Orders', 'shopping-cart', $rows->map(fn ($o) => [
                'title' => ($o->order_number ?: 'Order #' . $o->id) . ' · ' . ($o->customer->name ?? 'No customer'),
                'sub' => $this->join([
                    optional($o->order_date)->format('d M Y') ?? (string) $o->order_date,
                    'Rs ' . number_format((float) $o->total_amount),
                    ucwords(str_replace('_', ' ', (string) $o->order_status)),
                ]),
                'url' => route('orders.show', $o->id),
            ]));
        }

        if ($user->can('manage-sewing-orders')) {
            $rows = SewingOrder::with('customer')
                ->where(function ($w) use ($customerMatch, $like, $id) {
                    $w->where('sewing_order_number', 'like', $like)->orWhereHas('customer', $customerMatch);
                    if ($id) {
                        $w->orWhere('id', $id);
                    }
                })
                ->latest()->limit(self::PER_GROUP)->get();

            $this->push($groups, 'Sewing orders', 'scissors', $rows->map(fn ($o) => [
                'title' => ($o->sewing_order_number ?: 'Sewing order #' . $o->id) . ' · ' . ($o->customer->name ?? 'No customer'),
                'sub' => $this->join([
                    $o->delivery_date ? 'Delivery ' . \Illuminate\Support\Carbon::parse($o->delivery_date)->format('d M Y') : null,
                    'Rs ' . number_format((float) $o->total_amount),
                    ucwords(str_replace('_', ' ', (string) $o->order_status)),
                ]),
                'url' => route('sewing-orders.show', $o->id),
            ]));
        }

        return response()->json(['q' => $q, 'groups' => $groups]);
    }

    private function push(array &$groups, string $label, string $icon, $items): void
    {
        if ($items->isNotEmpty()) {
            $groups[] = ['label' => $label, 'icon' => $icon, 'items' => $items->values()->all()];
        }
    }

    private function join(array $parts): string
    {
        return implode(' · ', array_filter(array_map(fn ($p) => trim((string) $p), $parts), fn ($p) => $p !== ''));
    }
}
