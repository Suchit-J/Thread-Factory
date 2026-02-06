<div class="max-w-4xl mx-auto p-6">
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200 mb-8">
        <h2 class="font-black uppercase text-xs tracking-widest mb-4">Add New Dealer</h2>
        <div class="flex gap-4">
            <input type="text" wire:model="name" placeholder="DEALER NAME"
                class="flex-1 h-12 bg-slate-50 border border-slate-200 rounded-xl px-4 font-bold outline-none">
            <input type="text" wire:model="city" placeholder="CITY"
                class="flex-1 h-12 bg-slate-50 border border-slate-200 rounded-xl px-4 font-bold outline-none">
            <button wire:click="addCustomer"
                class="bg-blue-600 text-white px-8 rounded-xl font-black uppercase text-xs">Save</button>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-slate-50 text-[10px] font-black uppercase text-slate-400">
                <tr>
                    <th class="p-4">Name</th>
                    <th class="p-4">City</th>
                    <th class="p-4"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @foreach ($customers as $c)
                    <tr class="hover:bg-slate-50">
                        <td class="p-4 font-black text-slate-800">{{ $c->name }}</td>
                        <td class="p-4 text-xs font-bold text-slate-500">{{ $c->city }}</td>
                        <td class="p-4 text-right">
                            <button
                                wire:confirm="Are you sure? This will permanently remove the dealer from the master list."
                                wire:click="deleteCustomer({{ $c->id }})"
                                class="text-red-400 hover:text-red-600">Delete</button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
