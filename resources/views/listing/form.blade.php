<div class="relative overflow-x-auto border p-3 mt-3">

        


        {{-- খানা শনাক্তকরণ --}}
        <div class="flex justify-left mt-3 gap-2">
            <div class=" flex items-center p-2">পিএসইউ নম্বর:</div>
            <div class=" w-[140px]">
                <input type="text" name="psu_number" class="w-full border" required onkeyup="getChapter()" placeholder=" ....../....../......">
                <input type="hidden-" name="psu_id" id="psu_id" value="">
            </div>
            <span id="load" class="p-2 text-orange-400"></span>
        </div>

        
        {{--  --}}
        <table class="w-full text-left border-gray-200">
            <tr class="border-b hover:bg-blue-100">
                <td class="p-2">লিষ্টিংকৃত খানা নম্বর</td>
                <td class="p-2">
                    <input type="text" class="w-full" name="household_number" value="{{ old('household_number', isset($data) ? $data->household_number : '') }}" required  placeholder=" লিষ্টিংকৃত খানা নম্বর" />
                    @error('household_number')
                        <span class="text-sm text-red-500" role="alert">{{ $message }}</span>
                    @enderror
                </td>
            </tr>
            <tr class="border-b hover:bg-blue-100">
                <td class="p-2">খানা প্রধানের নাম?</td>
                <td class="p-2">
                    <input type="text" class="w-full" name="hhh_name" value="{{ old('hhh_name', isset($data) ? $data->hhh_name : '') }}" required  placeholder=" খানা প্রধানের নাম" />
                    @error('hhh_name')
                        <span class="text-sm text-red-500" role="alert">{{ $message }}</span>
                    @enderror
                </td>
            </tr>
            <tr class="border-b hover:bg-blue-100">
                <td class="p-2">খানা প্রধানের পিতা/স্বামীর নাম?</td>
                <td class="p-2">
                    <input type="text" class="w-full" name="hhh_father_husband" value="{{ old('hhh_father_husband', isset($data) ? $data->hhh_father_husband : '') }}" required  placeholder=" খানা প্রধানের পিতা/স্বামীর নাম" />
                    @error('hhh_father_husband')
                        <span class="text-sm text-red-500" role="alert">{{ $message }}</span>
                    @enderror
                </td>
            </tr>        
            <tr class="border-b hover:bg-blue-100">
                <td class="p-2">খানা প্রধানের মাতার নাম?</td>
                <td class="p-2">
                    <input type="text" class="w-full" name="hhh_mother" value="{{ old('hhh_mother', isset($data) ? $data->hhh_mother : '') }}" required  placeholder=" খানা প্রধানের মাতার নাম" />
                    @error('hhh_mother')
                        <span class="text-sm text-red-500" role="alert">{{ $message }}</span>
                    @enderror
                </td>
            </tr>        
            <tr class="border-b hover:bg-blue-100">
                <td class="p-2">খানা প্রধানের লিঙ্গ?</td>
                <td class="p-2 flex">
                    @foreach (genders() as $gk => $gender)
                        <label class="flex-1 p-2 bg-blue-200 me-1">
                            {{ $gender }}:
                            <input type="radio" name="hhh_gender" value="{{ $gk }}" class="border focus:ring-2 focus:ring-green-400 focus:outline-none">
                        </label>
                    @endforeach
                    {{-- <input type="text" class="w-full" name="hhh_gender" value="{{ old('gender', isset($data) ? $data->gender : '') }}" required  placeholder=" খানা প্রধানের লিঙ্গ" /> --}}
                    @error('hhh_gender')
                        <span class="text-sm text-red-500" role="alert">{{ $message }}</span>
                    @enderror
                </td>
            </tr>
            <tr class="border-b hover:bg-blue-100">
                <td class="p-2">খানা প্রধানের বয়স?</td>
                <td class="p-2">
                    <input type="text" class="w-full" name="hhh_age" value="{{ old('hhh_age', isset($data) ? $data->hhh_age : '') }}" required  placeholder=" খানা প্রধানের বয়স" />
                    @error('hhh_age')
                        <span class="text-sm text-red-500" role="alert">{{ $message }}</span>
                    @enderror
                </td>
            </tr>
            <tr class="border-b hover:bg-blue-100">
                <td class="p-2">খানা প্রধানের পেশা?</td>
                <td class="p-2">
                    <input type="text" class="w-full" name="hhh_occupation" value="{{ old('hhh_occupation ', isset($data) ? $data->hhh_occupation  : '') }}" required  placeholder=" খানা প্রধানের পেশা" />
                    @error('hhh_occupation ')
                        <span class="text-sm text-red-500" role="alert">{{ $message }}</span>
                    @enderror
                </td>
            </tr>
            <tr class="border-b hover:bg-blue-100">
                <td class="p-2">খানার ঠিকানা: বাড়ীর নাম/নম্বর/হোল্ডিং নং/ফ্লাট নং/রাস্তা</td>
                <td class="p-2">
                    <input type="text" class="w-full" name="hh_address" value="{{ old('hhh_address ', isset($data) ? $data->hhh_address  : '') }}" required  placeholder=" বাড়ীর নাম/নম্বর/হোল্ডিং নং/ফ্লাট নং/রাস্তা" />
                    @error('hhh_address ')
                        <span class="text-sm text-red-500" role="alert">{{ $message }}</span>
                    @enderror
                </td>
            </tr>
            <tr class="border-b hover:bg-blue-100">
                <td class="p-2">খানার মোবাইল ফোন নম্বর?</td>
                <td class="p-2">
                    <input type="text" class="w-full" name="hh_phone" value="{{ old('hh_phone', isset($data) ? $data->hh_phone : '') }}" required  placeholder=" খানার মোবাইল ফোন নম্বর" />
                    @error('hh_phone')
                        <span class="text-sm text-red-500" role="alert">{{ $message }}</span>
                    @enderror
                </td>
            </tr>
            <tr class="border-b hover:bg-blue-100">
                <td class="p-2">খানার মোট সদস্য সংখ্যা কতজন?</td>
                <td class="p-2">
                    <input type="text" class="w-full" name="hh_members" value="{{ old('hh_members', isset($data) ? $data->hh_members : '') }}" required  placeholder=" খানার মোট সদস্য সংখ্যা কতজন" />
                    @error('hh_members')
                        <span class="text-sm text-red-500" role="alert">{{ $message }}</span>
                    @enderror
                </td>
            </tr>
            {{--  --}}
            <tr>
                <td class="p-2">খানায় ৬০ বছর বা তদূর্ধ্ব বয়সী কোনো সদস্য আছে কি?</td>
                <td class="p-2 flex gap-1 text-left">
                    <label class="flex-1 p-2 bg-blue-200 me-1">
                        হ্যাঁ:
                        <input type="radio" name="hh_elderly_live" value="1" class="border focus:ring-2 focus:ring-green-400 focus:outline-none">
                    </label>
                    <label class="flex-1 p-2 bg-blue-200 me-1">
                        না:
                        <input type="radio" name="hh_elderly_live" value="2" class="border focus:ring-2 focus:ring-green-400 focus:outline-none">
                    </label>
                </td>
            </tr>
            {{-- ========= --}}
            <tr>
                <td colspan="2"> 

                    <div x-data="{ members: 0 }">
                        <!-- Input Section -->
                        <div class="p-2 flex justify-center mt-3 gap-2">
                            <div class="flex items-center p-2">
                                খানায় ৬০ বছর বা তদূর্ধ্ব বয়সী কতজন সদস্য আছে?
                            </div>
                            <div class="w-[150px]">
                                <input type="number" min="0" x-model.number="members" name="number_of_hh_elderly"
                                    class="w-full border px-2 py-1 focus:outline-none focus:ring-2 focus:ring-green-400" 
                                    placeholder="সদস্যের সংখ্যা লিখুন">
                            </div>
                        </div>

                        <!-- Table Section -->
                        <div class="relative overflow-x-auto mt-3">
                            <table class="w-full border">
                                <thead>
                                    <tr class="bg-gray-100">
                                        <th class="p-2">#</th>
                                        <th class="p-2">খানায় থাকা ৬০ বছর বা তদূর্ধ্ব বয়সী সদস্যের নাম কি?</th>
                                        <th class="p-2">খানায় থাকা ৬০ বছর বা তদূর্ধ্ব বয়সী সদস্যের বয়স কত?</th>
                                    </tr>
                                </thead>    
                                <tbody>
                                    <template x-for="i in members" :key="i">
                                        <tr>
                                            <td class="p-2 text-center">
                                                <span x-text="String(i).padStart(2, '0')"></span>
                                            </td>
                                            <td class="p-2">
                                                <input type="text" :name="`hh_elderly_name[${i}]`" 
                                                    class="w-full border focus:outline-none focus:ring-2 focus:ring-green-400" placeholder="খানায় থাকা ৬০ বছর বা তদূর্ধ্ব বয়সী সদস্যের নাম কি?">
                                            </td>                        
                                            <td class="p-2">
                                                <input type="text" :name="`hh_elderly_age[${i}]`" 
                                                    class="w-full border focus:outline-none focus:ring-2 focus:ring-green-400" placeholder="খানায় থাকা ৬০ বছর বা তদূর্ধ্ব বয়সী সদস্যের বয়স কত?">
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </td>
            </tr>
            
            <tr><td colspan="2">&nbsp;</td></tr>
            <tr class="border-b hover:bg-blue-100">
                <td class="p-2" colspan="2">
                    মন্তব্য : 
                    <textarea name="comments" class="w-full"></textarea>
                </td>
            </tr>
        </table>

</div>


    