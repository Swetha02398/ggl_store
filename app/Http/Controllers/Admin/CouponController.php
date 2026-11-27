<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCouponRequest;
use App\Http\Requests\Admin\UpdateCouponRequest;
use App\Models\Shared\Coupon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CouponController extends Controller
{
    public function index(Request $request): View
    {
        $query = Coupon::query();

        if ($request->filled('search')) {
            $query->where('code', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', true);
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            }
        }

        $coupons = $query->latest()->paginate(15)->withQueryString();

        return view('admin.coupons.index', compact('coupons'));
    }

    public function store(StoreCouponRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['code'] = strtoupper(trim($data['code']));
        $data['is_active'] = $request->boolean('is_active', true);

        if (isset($data['min_order_amount'])) {
            $data['min_order_value'] = $data['min_order_amount'];
            unset($data['min_order_amount']);
        }
        if (isset($data['max_discount_amount'])) {
            $data['max_discount'] = $data['max_discount_amount'];
            unset($data['max_discount_amount']);
        }

        Coupon::create($data);

        return redirect()->route('admin.coupons.index')->with('success', 'Coupon code ' . $data['code'] . ' created successfully.');
    }

    public function update(UpdateCouponRequest $request, $coupon): RedirectResponse
    {
        $couponModel = $coupon instanceof Coupon ? $coupon : Coupon::findOrFail($coupon);

        $data = $request->validated();
        $data['code'] = strtoupper(trim($data['code']));
        $data['is_active'] = $request->boolean('is_active', false);

        if (isset($data['min_order_amount'])) {
            $data['min_order_value'] = $data['min_order_amount'];
            unset($data['min_order_amount']);
        }
        if (isset($data['max_discount_amount'])) {
            $data['max_discount'] = $data['max_discount_amount'];
            unset($data['max_discount_amount']);
        }

        $couponModel->update($data);

        return redirect()->route('admin.coupons.index')->with('success', 'Coupon ' . $couponModel->code . ' updated successfully.');
    }

    public function destroy($coupon): RedirectResponse
    {
        $couponModel = $coupon instanceof Coupon ? $coupon : Coupon::findOrFail($coupon);
        $code = $couponModel->code;
        $couponModel->delete();

        return redirect()->route('admin.coupons.index')->with('success', 'Coupon ' . $code . ' deleted successfully.');
    }
}
