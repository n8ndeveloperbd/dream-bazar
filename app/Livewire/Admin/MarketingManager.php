<?php

namespace App\Livewire\Admin;

use App\Models\Banner;
use App\Models\Coupon;
use App\Models\LandingPage;
use App\Models\PopupOffer;
use App\Models\Product;
use App\Models\SmsCampaign;
use Illuminate\Support\Str;
use Livewire\Attributes\Url;
use Livewire\Component;

class MarketingManager extends Component
{
    #[Url(as: 'tab')]
    public string $tab = 'coupons';

    // Coupon
    public string $couponCode = '';
    public string $couponType = 'percent';
    public int $couponValue = 10;
    public int $couponMinOrder = 0;
    public ?string $couponExpires = null;

    // Banner
    public string $bannerTitle = '';
    public string $bannerSubtitle = '';
    public string $bannerImage = 'images/hero-electronics.jpg';
    public string $bannerUrl = '/products';

    // Landing page
    public string $lpTitle = '';
    public ?int $lpProductId = null;
    public string $lpCta = 'Order Now';

    // Popup offer
    public string $popupTitle = '';
    public string $popupMessage = '';
    public string $popupCoupon = '';

    // SMS Campaign
    public string $smsTitle = '';
    public string $smsMessage = '';
    public string $smsAudience = 'all_customers';

    public function mount(string $initialTab = 'coupons'): void
    {
        $this->tab = request()->query('tab', $initialTab);
    }

    public function saveCoupon(): void
    {
        abort_unless(auth()->user()?->hasPermission('marketing.manage'), 403);
        $this->validate(['couponCode' => ['required', 'string', 'max:60'], 'couponValue' => ['required', 'integer', 'min:1']]);
        Coupon::updateOrCreate(
            ['code' => strtoupper(trim($this->couponCode))],
            ['type' => $this->couponType, 'value' => $this->couponValue, 'min_order_amount' => $this->couponMinOrder, 'expires_at' => $this->couponExpires ?: null, 'is_active' => true]
        );
        $this->reset(['couponCode', 'couponExpires']);
        session()->flash('msg', 'Coupon saved.');
    }

    public function deleteCoupon(int $id): void
    {
        abort_unless(auth()->user()?->hasPermission('marketing.manage'), 403);
        Coupon::whereKey($id)->delete();
    }

    public function saveBanner(): void
    {
        abort_unless(auth()->user()?->hasPermission('marketing.manage'), 403);
        $this->validate(['bannerTitle' => ['required', 'string', 'max:160']]);
        Banner::create(['title' => $this->bannerTitle, 'subtitle' => $this->bannerSubtitle ?: null, 'desktop_image' => $this->bannerImage, 'target_url' => $this->bannerUrl, 'is_active' => true]);
        $this->reset(['bannerTitle', 'bannerSubtitle']);
        session()->flash('msg', 'Banner added.');
    }

    public function deleteBanner(int $id): void
    {
        abort_unless(auth()->user()?->hasPermission('marketing.manage'), 403);
        Banner::whereKey($id)->delete();
    }

    public function saveLandingPage(): void
    {
        abort_unless(auth()->user()?->hasPermission('marketing.manage'), 403);
        $this->validate(['lpTitle' => ['required', 'string', 'max:160']]);
        LandingPage::create(['title' => $this->lpTitle, 'slug' => Str::slug($this->lpTitle).'-'.random_int(10, 99), 'product_id' => $this->lpProductId ?: null, 'cta_text' => $this->lpCta, 'is_active' => true]);
        $this->reset(['lpTitle', 'lpProductId']);
        session()->flash('msg', 'Landing page created.');
    }

    public function deleteLandingPage(int $id): void
    {
        abort_unless(auth()->user()?->hasPermission('marketing.manage'), 403);
        LandingPage::whereKey($id)->delete();
    }

    public function savePopup(): void
    {
        abort_unless(auth()->user()?->hasPermission('marketing.manage'), 403);
        $this->validate(['popupTitle' => ['required', 'string', 'max:160'], 'popupMessage' => ['required', 'string']]);
        PopupOffer::create(['title' => $this->popupTitle, 'message' => $this->popupMessage, 'coupon_code' => $this->popupCoupon ?: null, 'is_active' => true]);
        $this->reset(['popupTitle', 'popupMessage', 'popupCoupon']);
        session()->flash('msg', 'Popup offer saved.');
    }

    public function deletePopup(int $id): void
    {
        abort_unless(auth()->user()?->hasPermission('marketing.manage'), 403);
        PopupOffer::whereKey($id)->delete();
    }

    public function saveSmsCampaign(): void
    {
        abort_unless(auth()->user()?->hasPermission('marketing.manage'), 403);
        $this->validate(['smsTitle' => ['required', 'string', 'max:160'], 'smsMessage' => ['required', 'string', 'max:500']]);
        SmsCampaign::create(['title' => $this->smsTitle, 'message' => $this->smsMessage, 'audience' => $this->smsAudience, 'status' => 'draft', 'created_by' => auth()->id()]);
        $this->reset(['smsTitle', 'smsMessage']);
        session()->flash('msg', 'SMS campaign draft saved (configure SMS gateway to send).');
    }

    public function deleteSmsCampaign(int $id): void
    {
        abort_unless(auth()->user()?->hasPermission('marketing.manage'), 403);
        SmsCampaign::whereKey($id)->delete();
    }

    public function render()
    {
        return view('livewire.admin.marketing-manager', [
            'coupons' => Coupon::latest()->get(),
            'banners' => Banner::orderBy('sort_order')->latest()->get(),
            'landingPages' => LandingPage::with('product:id,name_en')->latest()->get(),
            'popups' => PopupOffer::latest()->get(),
            'smsCampaigns' => SmsCampaign::latest()->get(),
            'products' => Product::orderBy('name_en')->get(['id', 'name_en']),
        ]);
    }
}
