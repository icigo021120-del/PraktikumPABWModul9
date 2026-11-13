import { Head, Link } from '@inertiajs/react';
import { BookOpen, ClipboardList, ShieldCheck, Users } from 'lucide-react';
import { useSharedProps } from '@/hooks/use-shared-props';

type DashboardProps = {
    totalBuku: number;
    totalDipinjam: number;
    totalUsers: number | null;
};

const cardClass =
    'rounded-xl border border-sidebar-border/70 p-6 transition hover:bg-accent dark:border-sidebar-border';

export default function Dashboard({ totalBuku, totalDipinjam, totalUsers }: DashboardProps) {
    const { user, isAdmin } = useSharedProps();

    return (
        <>
            <Head title="Dashboard" />
            <div className="flex flex-1 flex-col gap-4 p-4">
                <div className="rounded-xl border border-sidebar-border/70 p-6 dark:border-sidebar-border">
                    <h1 className="text-xl font-semibold">Halo, {user.name}!</h1>
                    <p className="mt-1 flex items-center gap-2 text-sm text-muted-foreground">
                        <ShieldCheck className="size-4" />
                        Anda login sebagai {isAdmin ? 'Admin' : 'User'}.
                    </p>
                </div>

                <div className="grid gap-4 md:grid-cols-3">
                    <Link href="/buku" className={cardClass}>
                        <BookOpen className="size-6 text-muted-foreground" />
                        <p className="mt-4 text-3xl font-bold">{totalBuku}</p>
                        <p className="text-sm text-muted-foreground">Total judul buku</p>
                    </Link>
                    <Link href="/peminjaman" className={cardClass}>
                        <ClipboardList className="size-6 text-muted-foreground" />
                        <p className="mt-4 text-3xl font-bold">{totalDipinjam}</p>
                        <p className="text-sm text-muted-foreground">Sedang dipinjam</p>
                    </Link>
                    {isAdmin && totalUsers !== null && (
                        <Link href="/admin/users" className={cardClass}>
                            <Users className="size-6 text-muted-foreground" />
                            <p className="mt-4 text-3xl font-bold">{totalUsers}</p>
                            <p className="text-sm text-muted-foreground">Total user</p>
                        </Link>
                    )}
                </div>
            </div>
        </>
    );
}

Dashboard.layout = {
    breadcrumbs: [{ title: 'Dashboard', href: '/dashboard' }],
};