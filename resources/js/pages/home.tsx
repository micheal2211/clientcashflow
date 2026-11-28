import { Head } from "@inertiajs/react";
import { dashboard } from "@/routes";

export default function Dashboard() {
    return (
        <>
            <Head title="Home" />

            <div className="min-h-screen bg-gray-50 dark:bg-gray-950">
                {/* Hero Section */}
                <section className="mx-auto max-w-7xl px-6 py-16">
                    <div className="text-center">
                        <h1 className="text-5xl font-bold text-gray-900 dark:text-white">
                            Welcome to Your Dashboard
                        </h1>

                        <p className="mt-6 text-lg text-gray-600 dark:text-gray-300 max-w-2xl mx-auto">
                            Manage your projects, track your progress, and build
                            amazing applications with Laravel, React, Inertia,
                            and Tailwind CSS.
                        </p>

                        <div className="mt-8 flex justify-center gap-4">
                            <button className="rounded-lg bg-blue-600 px-6 py-3 font-semibold text-white hover:bg-blue-700 transition">
                                Get Started
                            </button>

                            <button className="rounded-lg border border-gray-300 px-6 py-3 font-semibold hover:bg-gray-100 dark:border-gray-700 dark:hover:bg-gray-800 transition">
                                Learn More
                            </button>
                        </div>
                    </div>
                </section>

                {/* Stats */}
                <section className="mx-auto grid max-w-7xl gap-6 px-6 md:grid-cols-3">
                    <div className="rounded-xl bg-white p-6 shadow dark:bg-gray-900">
                        <h2 className="text-lg font-semibold">Projects</h2>
                        <p className="mt-4 text-4xl font-bold text-blue-600">
                            12
                        </p>
                    </div>

                    <div className="rounded-xl bg-white p-6 shadow dark:bg-gray-900">
                        <h2 className="text-lg font-semibold">Tasks</h2>
                        <p className="mt-4 text-4xl font-bold text-green-600">
                            48
                        </p>
                    </div>

                    <div className="rounded-xl bg-white p-6 shadow dark:bg-gray-900">
                        <h2 className="text-lg font-semibold">Completed</h2>
                        <p className="mt-4 text-4xl font-bold text-purple-600">
                            32
                        </p>
                    </div>
                </section>

                {/* Recent Activity */}
                <section className="mx-auto max-w-7xl px-6 py-12">
                    <div className="rounded-xl bg-white p-8 shadow dark:bg-gray-900">
                        <h2 className="mb-6 text-2xl font-bold">
                            Recent Activity
                        </h2>

                        <div className="space-y-4">
                            <div className="rounded-lg border p-4">
                                ✅ Created a new project.
                            </div>

                            <div className="rounded-lg border p-4">
                                🚀 Deployed your latest application.
                            </div>

                            <div className="rounded-lg border p-4">
                                📚 Updated documentation.
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </>
    );
}

Dashboard.layout = {
    breadcrumbs: [
        {
            title: "Home",
            href: dashboard(),
        },
    ],
};