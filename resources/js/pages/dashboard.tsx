import { Head } from '@inertiajs/react';
import {
    Users,
    UserPlus,
    BriefcaseBusiness,
    CheckCircle2,
    TrendingUp,
    CalendarDays,
    ArrowUpRight,
    MoreHorizontal,
} from 'lucide-react';

const stats = [
    {
        title: 'Total Customers',
        value: '1,248',
        change: '+12.5%',
        icon: Users,
    },
    {
        title: 'New Leads',
        value: '186',
        change: '+8.2%',
        icon: UserPlus,
    },
    {
        title: 'Active Deals',
        value: '64',
        change: '+5.4%',
        icon: BriefcaseBusiness,
    },
    {
        title: 'Tasks Completed',
        value: '342',
        change: '+18.7%',
        icon: CheckCircle2,
    },
];

const deals = [
    {
        company: 'Acme Technologies',
        contact: 'John Carter',
        value: '₦2,450,000',
        stage: 'Proposal',
        probability: '75%',
    },
    {
        company: 'Prime Logistics',
        contact: 'Sarah Williams',
        value: '₦1,850,000',
        stage: 'Negotiation',
        probability: '60%',
    },
    {
        company: 'Greenfield Stores',
        contact: 'David Okoro',
        value: '₦950,000',
        stage: 'Qualified',
        probability: '40%',
    },
    {
        company: 'Nova Systems',
        contact: 'Michael James',
        value: '₦3,200,000',
        stage: 'Proposal',
        probability: '80%',
    },
];

const activities = [
    {
        title: 'New customer added',
        description: 'John Carter was added to customers',
        time: '10 minutes ago',
    },
    {
        title: 'Deal updated',
        description: 'Acme Technologies moved to Proposal',
        time: '35 minutes ago',
    },
    {
        title: 'Task completed',
        description: 'Follow up with Prime Logistics',
        time: '1 hour ago',
    },
    {
        title: 'New lead created',
        description: 'Greenfield Stores became a new lead',
        time: '2 hours ago',
    },
];

export default function Dashboard() {
    return (
        <>
            <Head title="Dashboard" />

            <div className="min-h-screen bg-slate-50 p-4 dark:bg-slate-950 sm:p-6 lg:p-8">
                {/* Header */}
                <div className="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                    <div>
                        <p className="text-sm font-medium text-slate-500 dark:text-slate-400">
                            Thursday, September 3, 2026
                        </p>

                        <h1 className="mt-1 text-2xl font-bold tracking-tight text-slate-900 dark:text-white sm:text-3xl">
                            Good morning, Michael 👋
                        </h1>

                        <p className="mt-1 text-sm text-slate-500 dark:text-slate-400">
                            Here&apos;s what&apos;s happening with your business today.
                        </p>
                    </div>

                    <button className="inline-flex items-center justify-center gap-2 rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-slate-800 dark:bg-white dark:text-slate-900 dark:hover:bg-slate-200">
                        <UserPlus className="h-4 w-4" />
                        Add Customer
                    </button>
                </div>

                {/* Stats */}
                <div className="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                    {stats.map((stat) => {
                        const Icon = stat.icon;

                        return (
                            <div
                                key={stat.title}
                                className="rounded-xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900"
                            >
                                <div className="flex items-start justify-between">
                                    <div>
                                        <p className="text-sm font-medium text-slate-500 dark:text-slate-400">
                                            {stat.title}
                                        </p>

                                        <p className="mt-2 text-2xl font-bold text-slate-900 dark:text-white">
                                            {stat.value}
                                        </p>
                                    </div>

                                    <div className="rounded-lg bg-slate-100 p-2.5 dark:bg-slate-800">
                                        <Icon className="h-5 w-5 text-slate-700 dark:text-slate-200" />
                                    </div>
                                </div>

                                <div className="mt-4 flex items-center gap-1 text-sm">
                                    <TrendingUp className="h-4 w-4 text-emerald-500" />
                                    <span className="font-medium text-emerald-600">
                                        {stat.change}
                                    </span>
                                    <span className="text-slate-400">
                                        vs last month
                                    </span>
                                </div>
                            </div>
                        );
                    })}
                </div>

                {/* Main content */}
                <div className="mt-6 grid gap-6 xl:grid-cols-3">
                    {/* Sales overview */}
                    <div className="rounded-xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900 xl:col-span-2">
                        <div className="flex items-center justify-between">
                            <div>
                                <h2 className="font-semibold text-slate-900 dark:text-white">
                                    Sales Overview
                                </h2>

                                <p className="mt-1 text-sm text-slate-500 dark:text-slate-400">
                                    Revenue performance over the last 7 months
                                </p>
                            </div>

                            <button className="rounded-lg border border-slate-200 px-3 py-2 text-sm text-slate-600 hover:bg-slate-50 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800">
                                Last 7 months
                            </button>
                        </div>

                        {/* Simple chart */}
                        <div className="mt-8 flex h-64 items-end gap-3 sm:gap-6">
                            {[
                                ['Mar', 42],
                                ['Apr', 58],
                                ['May', 48],
                                ['Jun', 72],
                                ['Jul', 64],
                                ['Aug', 86],
                                ['Sep', 94],
                            ].map(([month, height]) => (
                                <div
                                    key={month}
                                    className="flex flex-1 flex-col items-center gap-3"
                                >
                                    <div className="flex h-52 w-full items-end">
                                        <div
                                            className="w-full rounded-t-lg bg-slate-900 transition hover:bg-slate-700 dark:bg-white dark:hover:bg-slate-200"
                                            style={{
                                                height: `${height}%`,
                                            }}
                                        />
                                    </div>

                                    <span className="text-xs font-medium text-slate-500">
                                        {month}
                                    </span>
                                </div>
                            ))}
                        </div>
                    </div>

                    {/* Activity */}
                    <div className="rounded-xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                        <div className="flex items-center justify-between">
                            <div>
                                <h2 className="font-semibold text-slate-900 dark:text-white">
                                    Recent Activity
                                </h2>

                                <p className="mt-1 text-sm text-slate-500 dark:text-slate-400">
                                    Latest updates
                                </p>
                            </div>

                            <button className="text-sm font-medium text-slate-600 hover:text-slate-900 dark:text-slate-300 dark:hover:text-white">
                                View all
                            </button>
                        </div>

                        <div className="mt-6 space-y-5">
                            {activities.map((activity, index) => (
                                <div key={activity.title} className="flex gap-3">
                                    <div className="mt-1 flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-slate-100 text-xs font-bold text-slate-700 dark:bg-slate-800 dark:text-slate-200">
                                        {index + 1}
                                    </div>

                                    <div className="min-w-0">
                                        <p className="text-sm font-medium text-slate-900 dark:text-white">
                                            {activity.title}
                                        </p>

                                        <p className="mt-0.5 text-sm text-slate-500 dark:text-slate-400">
                                            {activity.description}
                                        </p>

                                        <p className="mt-1 text-xs text-slate-400">
                                            {activity.time}
                                        </p>
                                    </div>
                                </div>
                            ))}
                        </div>
                    </div>
                </div>

                {/* Deals */}
                <div className="mt-6 rounded-xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    <div className="flex items-center justify-between border-b border-slate-200 p-6 dark:border-slate-800">
                        <div>
                            <h2 className="font-semibold text-slate-900 dark:text-white">
                                Active Deals
                            </h2>

                            <p className="mt-1 text-sm text-slate-500 dark:text-slate-400">
                                Your most important sales opportunities
                            </p>
                        </div>

                        <button className="text-sm font-medium text-slate-600 hover:text-slate-900 dark:text-slate-300 dark:hover:text-white">
                            View all deals
                        </button>
                    </div>

                    <div className="overflow-x-auto">
                        <table className="w-full min-w-[700px]">
                            <thead>
                                <tr className="border-b border-slate-200 text-left dark:border-slate-800">
                                    <th className="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-slate-500">
                                        Company
                                    </th>
                                    <th className="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-slate-500">
                                        Contact
                                    </th>
                                    <th className="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-slate-500">
                                        Deal Value
                                    </th>
                                    <th className="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-slate-500">
                                        Stage
                                    </th>
                                    <th className="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-slate-500">
                                        Probability
                                    </th>
                                    <th className="px-6 py-4" />
                                </tr>
                            </thead>

                            <tbody>
                                {deals.map((deal) => (
                                    <tr
                                        key={deal.company}
                                        className="border-b border-slate-100 last:border-0 dark:border-slate-800"
                                    >
                                        <td className="px-6 py-4">
                                            <div className="flex items-center gap-3">
                                                <div className="flex h-9 w-9 items-center justify-center rounded-lg bg-slate-100 text-xs font-bold text-slate-700 dark:bg-slate-800 dark:text-slate-200">
                                                    {deal.company
                                                        .split(' ')
                                                        .map((word) => word[0])
                                                        .slice(0, 2)
                                                        .join('')}
                                                </div>

                                                <span className="font-medium text-slate-900 dark:text-white">
                                                    {deal.company}
                                                </span>
                                            </div>
                                        </td>

                                        <td className="px-6 py-4 text-sm text-slate-600 dark:text-slate-300">
                                            {deal.contact}
                                        </td>

                                        <td className="px-6 py-4 text-sm font-semibold text-slate-900 dark:text-white">
                                            {deal.value}
                                        </td>

                                        <td className="px-6 py-4">
                                            <span className="rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-700 dark:bg-slate-800 dark:text-slate-200">
                                                {deal.stage}
                                            </span>
                                        </td>

                                        <td className="px-6 py-4">
                                            <div className="flex items-center gap-2">
                                                <div className="h-1.5 w-16 overflow-hidden rounded-full bg-slate-200 dark:bg-slate-700">
                                                    <div
                                                        className="h-full rounded-full bg-slate-900 dark:bg-white"
                                                        style={{
                                                            width: deal.probability,
                                                        }}
                                                    />
                                                </div>

                                                <span className="text-xs text-slate-500">
                                                    {deal.probability}
                                                </span>
                                            </div>
                                        </td>

                                        <td className="px-6 py-4">
                                            <button className="rounded-lg p-2 hover:bg-slate-100 dark:hover:bg-slate-800">
                                                <MoreHorizontal className="h-4 w-4 text-slate-500" />
                                            </button>
                                        </td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>
                </div>

                {/* Quick actions */}
                <div className="mt-6 grid gap-4 sm:grid-cols-3">
                    <button className="flex items-center justify-between rounded-xl border border-slate-200 bg-white p-5 text-left shadow-sm transition hover:border-slate-300 hover:shadow dark:border-slate-800 dark:bg-slate-900 dark:hover:border-slate-700">
                        <div>
                            <p className="font-semibold text-slate-900 dark:text-white">
                                Add Lead
                            </p>
                            <p className="mt-1 text-sm text-slate-500">
                                Create a new sales lead
                            </p>
                        </div>

                        <ArrowUpRight className="h-5 w-5 text-slate-400" />
                    </button>

                    <button className="flex items-center justify-between rounded-xl border border-slate-200 bg-white p-5 text-left shadow-sm transition hover:border-slate-300 hover:shadow dark:border-slate-800 dark:bg-slate-900 dark:hover:border-slate-700">
                        <div>
                            <p className="font-semibold text-slate-900 dark:text-white">
                                Create Task
                            </p>
                            <p className="mt-1 text-sm text-slate-500">
                                Assign work to your team
                            </p>
                        </div>

                        <CheckCircle2 className="h-5 w-5 text-slate-400" />
                    </button>

                    <button className="flex items-center justify-between rounded-xl border border-slate-200 bg-white p-5 text-left shadow-sm transition hover:border-slate-300 hover:shadow dark:border-slate-800 dark:bg-slate-900 dark:hover:border-slate-700">
                        <div>
                            <p className="font-semibold text-slate-900 dark:text-white">
                                Schedule Meeting
                            </p>
                            <p className="mt-1 text-sm text-slate-500">
                                Plan your next meeting
                            </p>
                        </div>

                        <CalendarDays className="h-5 w-5 text-slate-400" />
                    </button>
                </div>
            </div>
        </>
    );
}