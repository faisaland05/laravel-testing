<div class="relative overflow-x-auto border p-3 mt-3">
    <table class="w-full text-left border-gray-200">
        <tr class="border-b">
            <td class="p-2">Name</td>
            <td class="p-2">
                <input type="text" class="w-full" name="name" value="{{ old('name', isset($data) ? $data->name : '') }}" required  placeholder="Your Name " />
                @error('name')
                    <span class="text-sm text-red-500" role="alert">{{ $message }}</span>
                @enderror
            </td>
            <td rowspan="3" colspan="2">
                <img src="{{ asset('storage/users/'.old('avatar', isset($data) ? $data->avatar : '')) }}" id="avatar" class="max-w-[120px]" alt="">
            </td>
        </tr>
        <tr class="border-b">
            <td class="p-2">Email</td>
            <td class="p-2">
                <input type="email" class="w-full" name="email" value="{{ old('email', isset($data) ? $data->email : '') }}" placeholder="E-mail address" required />
                @error('email')
                    <span class="text-sm text-red-500" role="alert">{{ $message }}</span>
                @enderror
            </td>
        </tr>        
        <tr class="border-b">
            <td class="p-2">Phone</td>
            <td class="p-2">
                <input type="text" class="w-full" name="phone" value="{{ old('phone', isset($data) ? $data->phone : '') }}" placeholder="Phone Number" />
                @error('phone')
                    <span class="text-sm text-red-500" role="alert">{{ $message }}</span>
                @enderror
            </td>
        </tr>               
        <tr class="border-b">
            <td class="p-2">NID</td>
            <td class="p-2">
                <input type="text" class="w-full" name="nid" value="{{ old('nid', isset($data) ? $data->nid : '') }}" placeholder="National ID No" />
                @error('nid')
                    <span class="text-sm text-red-500" role="alert">{{ $message }}</span>
                @enderror
            </td>
            
            <td class="p-2">Profile / Avatar</td>
            <td class="p-2">
                <input type="file"  class="w-70 border" name="avatar" value="" onchange="document.getElementById('avatar').src = window.URL.createObjectURL(this.files[0])">
                @error('avatar')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </td>
        </tr>       
        <tr class="border-b">
            <td class="p-2">Supervisor</td>
            <td class="p-2">
                <select wire:model.live="supervisor_id" id="supervisor_id" name="supervisor_id" class="w-full focus:outline-none focus:ring-2 focus:ring-green-400">
                    <option value="">নির্বাচন করুন...</option>                                    
                    @foreach ($adminUser as $val)
                        <option value="{{ $val->id }}"  {{ old('supervisor_id') == $val->id || session('supervisor_id')==$val->id || (isset($data) && $val->id == $data->supervisor_id) ? "selected" : "" }}>{{ $val->name }}</option>
                    @endforeach
                </select>
                @error('supervisor_id')
                    <span class="text-sm text-red-500" role="alert">{{ $message }}</span>
                @enderror
            </td>
            <td class="p-2">User Role</td>
            <td class="p-2">
                <select wire:model.live="role" id="role" name="role" class="w-full focus:outline-none focus:ring-2 focus:ring-green-400">
                    <option value="">নির্বাচন করুন...</option>                                    
                    {{-- @foreach (userRole() as $rKey => $rName)
                        <option value="{{ $rKey }}" {{ old('role') == $rKey || session('role')==$rKey || (isset($data) && $rKey == $data->role) ? "selected" : "" }}>{{ $rName }}</option>
                    @endforeach --}}
                </select>
                @error('role')
                    <span class="text-sm text-red-500" role="alert">{{ $message }}</span>
                @enderror
            </td>
        </tr>
               
        <tr class="border-b">
            <td class="p-2">Password</td>
            <td class="p-2">
                <input type="text" class="w-full" name="password" @if(!isset($data)) @endif placeholder="Password.."   />
                @error('password')
                    <span class="text-sm text-red-500" role="alert">{{ $message }}</span>
                @enderror
            </td>
        </tr>


    </table>
</div>


    