import './bootstrap';
import Alpine from 'alpinejs';
import {
    ArrowUpRight,
    Award,
    BookOpen,
    Building2,
    Calendar,
    Check,
    ChevronDown,
    ChevronRight,
    Copy,
    Download,
    ExternalLink,
    Eye,
    EyeOff,
    FileCheck2,
    GraduationCap,
    Heart,
    Home,
    LogIn,
    LogOut,
    Megaphone,
    Menu,
    MessageSquare,
    Pencil,
    Plus,
    Search,
    Settings,
    Share2,
    ShieldCheck,
    Tag,
    Trash2,
    Users,
    X,
    createIcons,
} from 'lucide';
import { initMotion } from './motion';
import { initSpa } from './spa';

window.Alpine = Alpine;
Alpine.start();

const initUi = () => {
    createIcons({
        icons: {
            ArrowUpRight,
            Award,
            BookOpen,
            Building2,
            Calendar,
            Check,
            ChevronDown,
            ChevronRight,
            Copy,
            Download,
            ExternalLink,
            Eye,
            EyeOff,
            FileCheck2,
            GraduationCap,
            Heart,
            Home,
            LogIn,
            LogOut,
            Megaphone,
            Menu,
            MessageSquare,
            Pencil,
            Plus,
            Search,
            Settings,
            Share2,
            ShieldCheck,
            Tag,
            Trash2,
            Users,
            X,
        },
        attrs: {
            'stroke-width': '1.75',
        },
    });

    initMotion();
};

const startApp = () => {
    initUi();
    initSpa(initUi);
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', startApp);
} else {
    startApp();
}
