@extends('layouts.admin')

@section('title', __('គ្រប់គ្រងអ្នកប្រើប្រាស់'))
@section('page-title', __('អ្នកប្រើប្រាស់'))
@section('breadcrumb', 'EADMS / ' . __('អ្នកប្រើប្រាស់'))

@section('content')
<div x-data="userManagement()" style="display:flex; flex-direction:column; gap:1.75rem;">

    {{-- Header & Actions --}}
    <x-page-header :title="__('បញ្ជីអ្នកប្រើប្រាស់')" :subtitle="__('គ្រប់គ្រងគណនី និងសិទ្ធិប្រើប្រាស់ក្នុងប្រព័ន្ធ')">
        <x-slot:actions>
            <button @click="openCreateModal()" class="btn-primary inline-flex items-center gap-2 font-khmer shadow-sm hover:shadow transition-all">
                <i data-lucide="plus" class="w-4 h-4"></i>
                {{ __('+ បង្កើតអ្នកប្រើប្រាស់ថ្មី') }}
            </button>
        </x-slot:actions>
    </x-page-header>

    {{-- Data Table --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left font-khmer border-collapse">
                <thead class="bg-primary text-white border-b border-emerald-900/40">
                    <tr>
                        <th scope="col" class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-white">
                            {{ __('ឈ្មោះ / អ៊ីមែល') }}
                        </th>
                        <th scope="col" class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-white">
                            {{ __('តួនាទី') }}
                        </th>
                        <th scope="col" class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-white">
                            {{ __('ការិយាល័យ / ដេប៉ាតឺម៉ង់') }}
                        </th>
                        <th scope="col" class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-white text-center">
                            {{ __('ស្ថានភាព') }}
                        </th>
                        <th scope="col" class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-white text-right">
                            {{ __('សកម្មភាព') }}
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($users as $user)
                        <tr class="bg-white hover:bg-gray-50 transition-colors duration-150 border-b border-gray-200">
                            {{-- Name & Email --}}
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="w-10 h-10 rounded-full object-cover shrink-0 border border-gray-200 shadow-sm">
                                    <div>
                                        <div class="text-gray-900 font-medium font-khmer text-base leading-snug">
                                            {{ $user->name }}
                                        </div>
                                        <div class="text-gray-500 text-sm font-sans flex items-center gap-1.5 mt-0.5">
                                            <span>{{ $user->username }}</span>
                                            <span class="text-gray-300">&bull;</span>
                                            <span>{{ $user->email }}</span>
                                        </div>
                                    </div>
                                </div>
                            </td>

                            {{-- Role --}}
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium font-khmer bg-gray-100 text-gray-900 border border-gray-200">
                                    {{ __(trim(collect(explode('/', $user->role?->description))->first() ?? 'N/A')) }}
                                </span>
                            </td>

                            {{-- Department --}}
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 font-khmer font-medium">
                                {{ app()->getLocale() == 'en' && $user->department && !empty($user->department->name_en) ? $user->department->name_en : ($user->department->department_name ?? '—') }}
                            </td>

                            {{-- Status --}}
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                @if($user->status === 'active')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium font-khmer bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        {{ __('សកម្ម') }}
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium font-khmer bg-rose-50 text-rose-700 border border-rose-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                        {{ __('អសកម្ម') }}
                                    </span>
                                @endif
                            </td>

                            {{-- Actions --}}
                            <td class="px-6 py-4 whitespace-nowrap text-right">
                                <div class="inline-flex items-center justify-end gap-2">
                                    <button @click="openEditModal({{ json_encode($user) }})" 
                                            class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-gray-50 hover:bg-blue-50 text-gray-600 hover:text-blue-600 border border-gray-200 hover:border-blue-200 transition-colors shadow-xs" 
                                            title="{{ __('កែប្រែ') }}">
                                        <i data-lucide="edit-3" class="w-4 h-4"></i>
                                    </button>
                                    @if(auth()->id() !== $user->user_id)
                                    <form action="{{ route('users.destroy', $user->user_id) }}" method="POST" onsubmit="return confirm('{{ __('តើអ្នកពិតជាចង់លុបអ្នកប្រើប្រាស់នេះមែនទេ?') }}');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-gray-50 hover:bg-red-50 text-gray-600 hover:text-red-600 border border-gray-200 hover:border-red-200 transition-colors shadow-xs" 
                                                title="{{ __('លុប') }}">
                                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                                        </button>
                                    </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-gray-500 font-khmer">
                                <i data-lucide="users" class="w-10 h-10 mx-auto text-gray-300 mb-3"></i>
                                <p class="text-base font-medium text-gray-600">{{ __('មិនមានអ្នកប្រើប្រាស់ទេ') }}</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- User Modal (Create & Edit) --}}
    <div x-show="modalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0">
         
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-2xl mx-4 max-h-[90vh] overflow-y-auto">
            <form :action="formAction" method="POST" enctype="multipart/form-data" autocomplete="off">
                @csrf
                <template x-if="isEdit">
                    @method('PUT')
                </template>

                <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between bg-slate-50 rounded-t-xl">
                    <h2 class="font-khmer-title text-xl text-slate-900 font-bold" x-text="isEdit ? '{{ __('កែប្រែអ្នកប្រើប្រាស់') }}' : '{{ __('បង្កើតអ្នកប្រើប្រាស់ថ្មី') }}'"></h2>
                    <button type="button" @click="closeModal()" class="text-slate-500 hover:text-slate-700">
                        <i data-lucide="x" class="w-6 h-6"></i>
                    </button>
                </div>

                <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-5" style="font-family:'Siemreap',sans-serif;">
                    
                    {{-- Name --}}
                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-slate-800 mb-2">{{ __('ឈ្មោះពេញ') }}</label>
                        <input type="text" name="name" x-model="formData.name" required class="eadms-input w-full" placeholder="{{ __('បញ្ចូលឈ្មោះពេញ') }}">
                    </div>

                    {{-- Username --}}
                    <div>
                        <label class="block text-sm font-semibold text-slate-800 mb-2">{{ __('ឈ្មោះគណនី (Username)') }}</label>
                        <input type="text" name="username" x-model="formData.username" required class="eadms-input w-full" placeholder="Ex: admin.it">
                    </div>

                    {{-- Email --}}
                    <div>
                        <label class="block text-sm font-semibold text-slate-800 mb-2">{{ __('អ៊ីមែល (Email)') }}</label>
                        <input type="email" name="email" x-model="formData.email" required class="eadms-input w-full" placeholder="Ex: email@rpitssvr.edu.kh">
                    </div>

                    {{-- Password --}}
                    <div>
                        <label class="block text-sm font-semibold text-slate-800 mb-2">{{ __('ពាក្យសម្ងាត់') }} <span x-show="isEdit" class="text-xs font-normal text-slate-500">{{ __('(ទុកទទេបើមិនចង់ដូរ)') }}</span></label>
                        <input type="password" name="password" class="eadms-input w-full" :required="!isEdit" placeholder="••••••••" autocomplete="new-password">
                    </div>

                    {{-- Position --}}
                    <div>
                        <label class="block text-sm font-semibold text-slate-800 mb-2">{{ __('មុខតំណែង') }}</label>
                        <input type="text" name="position" x-model="formData.position" class="eadms-input w-full" placeholder="{{ __('បញ្ចូលមុខតំណែង') }}">
                    </div>

                    {{-- Role --}}
                    <div>
                        <label class="block text-sm font-semibold text-slate-800 mb-2">{{ __('តួនាទី (Role)') }}</label>
                        <select name="role_id" x-model="formData.role_id" required class="eadms-input w-full">
                            <option value="">{{ __('-- ជ្រើសរើសតួនាទី --') }}</option>
                            @foreach($roles as $role)
                                <option value="{{ $role->role_id }}">{{ __($role->description) }} ({{ $role->role_name }})</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Department --}}
                    <div>
                        <label class="block text-sm font-semibold text-slate-800 mb-2">{{ __('ការិយាល័យ / ដេប៉ាតឺម៉ង់') }}</label>
                        <select name="department_id" x-model="formData.department_id" class="eadms-input w-full">
                            <option value="">{{ __('-- ជ្រើសរើសទីតាំង (បើមាន) --') }}</option>
                            @foreach($departments as $dept)
                                <option value="{{ $dept->department_id }}">{{ app()->getLocale() == 'en' && !empty($dept->name_en) ? $dept->name_en : $dept->department_name }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Status --}}
                    <div x-show="isEdit">
                        <label class="block text-sm font-semibold text-slate-800 mb-2">{{ __('ស្ថានភាព') }}</label>
                        <select name="status" x-model="formData.status" class="eadms-input w-full">
                            <option value="active">{{ __('សកម្ម (Active)') }}</option>
                            <option value="inactive">{{ __('អសកម្ម (Inactive)') }}</option>
                        </select>
                    </div>

                    {{-- Avatar --}}
                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-slate-800 mb-2">{{ __('រូបថតប្រវត្តិរូប (Avatar)') }}</label>
                        <input type="file" name="avatar" accept="image/*" class="eadms-input w-full p-2">
                        <p class="text-xs text-slate-600 font-medium mt-1">{{ __('អនុញ្ញាត: JPG, PNG, GIF ។ ទំហំអតិបរមា 2MB។') }}</p>
                    </div>

                </div>

                <div class="px-6 py-4 bg-slate-50 border-t border-gray-100 flex justify-end gap-3 rounded-b-xl" style="font-family:'Siemreap',sans-serif;">
                    <button type="button" @click="closeModal()" class="btn-outline">{{ __('បោះបង់') }}</button>
                    <button type="submit" class="btn-primary" x-text="isEdit ? '{{ __('រក្សាទុក') }}' : '{{ __('បង្កើត') }}'"></button>
                </div>
            </form>
        </div>
    </div>

</div>

<script>
function userManagement() {
    return {
        modalOpen: false,
        isEdit: false,
        formAction: '{{ route('users.store') }}',
        formData: {
            name: '',
            username: '',
            email: '',
            position: '',
            role_id: '',
            department_id: '',
            status: 'active'
        },
        openCreateModal() {
            this.isEdit = false;
            this.formAction = '{{ route('users.store') }}';
            this.formData = {
                name: '', username: '', email: '', position: '', role_id: '', department_id: '', status: 'active'
            };
            this.modalOpen = true;
        },
        openEditModal(user) {
            this.isEdit = true;
            this.formAction = `/users/${user.user_id}`;
            this.formData = {
                name: user.name,
                username: user.username,
                email: user.email,
                position: user.position || '',
                role_id: user.role_id,
                department_id: user.department_id || '',
                status: user.status || 'active'
            };
            this.modalOpen = true;
        },
        closeModal() {
            this.modalOpen = false;
        }
    }
}
</script>
@endsection
