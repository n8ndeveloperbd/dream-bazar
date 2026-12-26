import {
    AlertTriangle,
    ArrowRight,
    BadgeCheck,
    Banknote,
    BarChart3,
    Bell,
    Boxes,
    CheckCircle,
    CheckCircle2,
    ChevronDown,
    ChevronLeft,
    ChevronRight,
    ChevronUp,
    Clock,
    Eye,
    Flame,
    Gauge,
    Gift,
    Headphones,
    Heart,
    Home,
    KeyRound,
    Layers,
    LayoutGrid,
    Lock,
    LogOut,
    Mail,
    MapPin,
    Megaphone,
    Menu,
    MessageCircle,
    Package,
    PanelLeftClose,
    PanelLeftOpen,
    Phone,
    PhoneCall,
    Radar,
    Receipt,
    RotateCcw,
    Search,
    SearchX,
    Settings,
    ShieldAlert,
    ShieldCheck,
    ShoppingBag,
    ShoppingCart,
    SlidersHorizontal,
    Sparkles,
    Store,
    Tag,
    TrendingUp,
    Truck,
    User,
    UserPlus,
    Users,
    Wallet,
    Wrench,
    X,
    XCircle,
    Zap,
    ZoomIn,
    createIcons,
} from 'lucide';

const dreamBazarIcons = {
    AlertTriangle,
    ArrowRight,
    BadgeCheck,
    Banknote,
    BarChart3,
    Bell,
    Boxes,
    CheckCircle,
    CheckCircle2,
    ChevronDown,
    ChevronLeft,
    ChevronRight,
    ChevronUp,
    Clock,
    Eye,
    Flame,
    Gauge,
    Gift,
    Headphones,
    Heart,
    Home,
    KeyRound,
    Layers,
    LayoutGrid,
    Lock,
    LogOut,
    Mail,
    MapPin,
    Megaphone,
    Menu,
    MessageCircle,
    Package,
    PanelLeftClose,
    PanelLeftOpen,
    Phone,
    PhoneCall,
    Radar,
    Receipt,
    RotateCcw,
    Search,
    SearchX,
    Settings,
    ShieldAlert,
    ShieldCheck,
    ShoppingBag,
    ShoppingCart,
    SlidersHorizontal,
    Sparkles,
    Store,
    Tag,
    TrendingUp,
    Truck,
    User,
    UserPlus,
    Users,
    Wallet,
    Wrench,
    X,
    XCircle,
    Zap,
    ZoomIn,
};

function renderLucideIcons() {
    createIcons({ icons: dreamBazarIcons });
}

document.addEventListener('DOMContentLoaded', renderLucideIcons);
document.addEventListener('livewire:navigated', renderLucideIcons);

document.addEventListener('livewire:initialized', () => {
    if (window.Livewire?.hook) {
        window.Livewire.hook('morph.updated', () => {
            requestAnimationFrame(renderLucideIcons);
        });
    }
});

window.refreshIcons = () => requestAnimationFrame(renderLucideIcons);

window.dreamBazarToggleWishlist = async (productId) => {
    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    const url = document.querySelector('meta[name="wishlist-toggle-url"]')?.getAttribute('content');
    if (!url || !token) return null;

    try {
        const res = await fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': token,
            },
            body: JSON.stringify({ product_id: productId }),
        });

        if (!res.ok) return null;
        const data = await res.json();

        window.dispatchEvent(new CustomEvent('wishlist-updated', {
            detail: { count: data.count, wishlist: data.wishlist, added: data.added, productId },
        }));

        window.dispatchEvent(new CustomEvent('toast', {
            detail: { message: data.message, type: data.added ? 'success' : 'info' },
        }));

        return data;
    } catch {
        return null;
    }
};
