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
    FileCheck2,
    GraduationCap,
    Home,
    LogIn,
    LogOut,
    Megaphone,
    Menu,
    Pencil,
    Plus,
    Search,
    Settings,
    ShieldCheck,
    Trash2,
    Users,
    X,
    createIcons,
} from 'lucide';
import { initMotion } from './motion';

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
            FileCheck2,
            GraduationCap,
            Home,
            LogIn,
            LogOut,
            Megaphone,
            Menu,
            Pencil,
            Plus,
            Search,
            Settings,
            ShieldCheck,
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

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initUi);
} else {
    initUi();
}
