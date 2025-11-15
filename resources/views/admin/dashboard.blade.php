<x-app-layout>
       <h1 class="text-3xl font-extrabold mb-8 bg-gradient-to-r from-violet-600 to-purple-600 text-transparent bg-clip-text text-center">
        Designer Handbags Admin Dashboard
    </h1>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">

        <div class="bg-white/80 backdrop-blur-xl shadow-xl rounded-2xl p-6 border border-violet-200 hover:scale-[1.02] transition-transform duration-300 hover:shadow-violet-300/50">
            <div class="flex justify-between items-center">
                <h2 class="text-lg font-semibold text-violet-700">Total Handbags</h2>
                <div class="p-3 bg-violet-100 rounded-xl">
                    👜
                </div>
            </div>
            <p id="totalHandbags" class="text-4xl font-extrabold mt-3 text-violet-900">0</p>
        </div>

        <div class="bg-white/80 backdrop-blur-xl shadow-xl rounded-2xl p-6 border border-violet-200 hover:scale-[1.02] transition-transform duration-300 hover:shadow-violet-300/50">
            <div class="flex justify-between items-center">
                <h2 class="text-lg font-semibold text-violet-700">Total Orders</h2>
                <div class="p-3 bg-violet-100 rounded-xl">
                    💳
                </div>
            </div>
            <p id="totalOrders" class="text-4xl font-extrabold mt-3 text-violet-900">0</p>
        </div>

        <div class="bg-white/80 backdrop-blur-xl shadow-xl rounded-2xl p-6 border border-violet-200 hover:scale-[1.02] transition-transform duration-300 hover:shadow-violet-300/50">
            <div class="flex justify-between items-center">
                <h2 class="text-lg font-semibold text-violet-700">Total Customers</h2>
                <div class="p-3 bg-violet-100 rounded-xl">
                    👩‍💼
                </div>
            </div>
            <p id="totalCustomers" class="text-4xl font-extrabold mt-3 text-violet-900">0</p>
        </div>

    </div>

    <div class="mt-12 bg-white/80 backdrop-blur-xl border border-violet-200 shadow-xl rounded-2xl p-8">
        <h2 class="text-2xl font-bold mb-6 text-violet-800">Recent Orders</h2>

        <div class="overflow-hidden rounded-xl border border-violet-200">
            <table class="w-full text-left">
                <thead class="bg-violet-100/80">
                    <tr>
                        <th class="p-4 text-violet-700">Order ID</th>
                        <th class="p-4 text-violet-700">Customer</th>
                        <th class="p-4 text-violet-700">Handbag</th>
                        <th class="p-4 text-violet-700">Amount</th>
                    </tr>
                </thead>
                <tbody id="ordersTable" class="divide-y divide-violet-200"></tbody>
            </table>
        </div>
    </div>

</div>

<script>
    const dashboardData = {
        totalHandbags: 85,
        totalOrders: 42,
        totalCustomers: 156,
        recentOrders: [
            { id: "#HB001", customer: "Sophia", handbag: "Gucci Dionysus", amount: "$2,450" },
            { id: "#HB002", customer: "Isabella", handbag: "Louis Vuitton Neverfull", amount: "$1,850" },
            { id: "#HB003", customer: "Olivia", handbag: "Chanel Classic Flap", amount: "$3,200" }
        ]
    };

    document.getElementById("totalHandbags").innerText = dashboardData.totalHandbags;
    document.getElementById("totalOrders").innerText = dashboardData.totalOrders;
    document.getElementById("totalCustomers").innerText = dashboardData.totalCustomers;

    const table = document.getElementById("ordersTable");
    dashboardData.recentOrders.forEach(order => {
        const row = `
            <tr class="hover:bg-violet-50 transition">
                <td class="p-4">${order.id}</td>
                <td class="p-4">${order.customer}</td>
                <td class="p-4">${order.handbag}</td>
                <td class="p-4 font-semibold text-violet-700">${order.amount}</td>
            </tr>
        `;
        table.innerHTML += row;
    });
</script>
</x-app-layout>
