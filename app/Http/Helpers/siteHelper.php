<?php

if (! function_exists('houseMaterials')) {
    function houseMaterials($key = null)
    {
        $array = [
            1 => 'সিমেন্ট/কংক্রিট/ইট/পোড়ামাটি', 
            2 => 'মোজাইক/টাইলস', 
            3 => 'মাটি',
            4 => 'কাঠ',
            5 => 'বাঁশ/চাটাই/তালগাছ/সুপারি গাছের গুড়ি ',
            6 => 'ঢেউটিন/ধাতব টিন/সিআই শিট',
            7 => 'খড়/ছন/গোলপাতা/তালপাতা/বিচালি/পলিথিন',
            8 => 'হাতে তৈরি টাইলস/ টালি',
            96 => 'অন্যান্য (উল্লেখ করুন)',
            10 => 'দেয়াল/ ছাদ/ ছাউনি নাই',
        ];

        if (is_numeric($key)) {
            if ($key == 0) {
                return '<span class="red">No Match!</span>';
            } else if ($key > 0) {
                return $array[$key];
            }
        } elseif ($key == '') {
            return $array;
        } else {
            return 'N/A';
        }
    }
}

if (! function_exists('wownership')) {
    function wownership($key = null)
    {
        $array = ['1' => 'নিজস্ব', '2' => 'ভাড়া (একক)', '3' => 'ভাড়া (সাবলেট)', '4' => 'বিনা ভাড়া'];
        
        if (is_numeric($key)) {
            if ($key == 0) {
                return '<span class="red">No Match!</span>';
            } else if ($key > 0) {
                return $array[$key];
            }
        } elseif ($key == '') {
            return $array;
        } else {
            return 'N/A';
        }
    }
}

if (! function_exists('watersupply')) {
    function watersupply($key = null)
    {
        $array = [
            11 => 'সাপ্লাই', 
            12 => 'টিউবওয়েল (গভীর/অগভীর)', 
            13 => 'সুরক্ষিত কূপ/কুয়া/ইদারা/রিংওয়েল',
            14 => 'অরক্ষিত কূপ/কুয়া/ইদারা/রিংওয়েল',
            15 => 'পুকুর/নদী/খাল/লেক',
            16 => 'ঝরনা/ছড়া/ঝিরি',
            17 => 'বৃষ্টির পানি',
            18 => 'বোতলজাত পানি/পানির জার',
            19 => 'ট‌্যাংকার-ট্রাক',
            20 => 'রিভার্স ওসমোসিস প্ল‌্যান্ট / পিএসএফ',
        ];

        if (is_numeric($key)) {
            if ($key == 0) {
                return '<span class="red">No Match!</span>';
            } else if ($key > 0) {
                return $array[$key];
            }
        } elseif ($key == '') {
            return $array;
        } else {
            return 'N/A';
        }
    }
}

if (! function_exists('sourcesOfElectricity')) {
    function sourcesOfElectricity($key = null)
    {
        $array = [
            1 => 'জাতীয় গ্রিড', 
            2 => 'মিনি গ্রিড', 
            3 => 'সৌর বিদ্যুৎ', 
            4 => 'মিনি সৌর গ্রিড', 
            5 => 'অন‌্যান‌্য (উল্লেখ করুন...)', 
            6 => 'বিদ‌্যুৎ সুবিধা নেই',
        ];

        if (is_numeric($key)) {
            if ($key == 0) {
                return '<span class="red">No Match!</span>';
            } else if ($key > 0) {
                return $array[$key];
            }
        } elseif ($key == '') {
            return $array;
        } else {
            return 'N/A';
        }
    }
}

if (! function_exists('toiletFacilities')) {
    function toiletFacilities($key = null)
    {
        $array = [
            11 => 'ফ্ল‌াশ করে পাইপের মাধ‌্যমে সুয়েরেজ সিস্টেমে অপসারণ', 
            12 => 'ফ্ল‌াশ করে নিরাপদ ট‌্যাংকে ধারণ', 
            13 => 'ফ্ল‌াশ করে নিরাপদ গর্তে (পিট ল‌্যাট্রিনে) ধারণ', 
            14 => 'ফ্ল‌াশ করে উন্মুক্ত নালায় অপসারণ', 
            15 => 'ফ্ল‌াশ করে কোথায় অপসারিত হয় তা জানি না', 
            16 => 'ভেন্টিলেটেড ইমপ্রুভড পিট (ভিআইপি) ল‌্যাট্রিন',
            17 => 'স্ল‌্যাবসহ সিঙ্গেল পিট ল‌্যাট্রিন',
            18 => 'স্ল‌্যাবসহ টুইন (ডাবল) পিট ল‌্যাট্রিন',
            19 => 'স্ল‌্যাব ছাড়া পিট/উন্মুক্ত পিট ল‌্যাট্রিন',
            20 => 'কমপোস্টিং ল‌্যাট্রিন',
            21 => 'বালতি',
            22 => 'খোলা/ঝুলন্ত ল‌্যাট্রিন',
            23 => 'ল‌্যাট্রিন নেই/ঝোপ-ঝাড়/মাঠ',
            96 => 'অন‌্যান‌্য (উল্লেখ করুন...)',
        ];

        if (is_numeric($key)) {
            if ($key == 0) {
                return '<span class="red">No Match!</span>';
            } else if ($key > 0) {
                return $array[$key];
            }
        } elseif ($key == '') {
            return $array;
        } else {
            return 'N/A';
        }
    }
}

if (! function_exists('genders')) {
    function genders($key = null)
    {
        $array = [
            1 => 'পুরুষ', 
            2 => 'মহিলা', 
            3 => 'হিজড়া',
        ];

        if (is_numeric($key)) {
            if ($key == 0) {
                return '<span class="red">No Match!</span>';
            } else if ($key > 0) {
                return $array[$key];
            }
        } elseif ($key == '') {
            return $array;
        } else {
            return 'N/A';
        }
    }
}

if (! function_exists('religions')) {
    function religions($key = null)
    {
        $array = [
            1 => 'ইসলাম', 
            2 => 'হিন্দু', 
            3 => 'বৌদ্ধ',
            4 => 'খ্রিষ্টান',
            5 => 'অন্যান্য',
        ];

        if (is_numeric($key)) {
            if ($key == 0) {
                return '<span class="red">No Match!</span>';
            } else if ($key > 0) {
                return $array[$key];
            }
        } elseif ($key == '') {
            return $array;
        } else {
            return 'N/A';
        }
    }
}

if (! function_exists('relationships')) {
    function relationships($key = null)
    {
        $array = [
            1 => 'খানা প্রধান',
            2 => 'স্বামী/স্ত্রী',
            3 => 'পুত্র/কন্যা',
            4 => 'ভাই/বোন',
            5 => 'পিতা/মাতা',
            6 => 'পুত্রবধু/জামাতা',
            7 => 'নাতি/নাতনী',
            8 => 'ভাতিজা/ভাতিজি',
            9 => 'ভাগিনা/ভাগিনী',
            10 => 'শ্বশুর/শাশুড়ি',
            11 => 'শ্যালক/শ্যালিকা',
            12 => 'গৃহকর্মী',
            13 => 'অন্যান্য আত্মীয়',
            14 => 'অনাত্মীয়',
        ];

        if (is_numeric($key)) {
            if ($key == 0) {
                return '<span class="red">No Match!</span>';
            } else if ($key > 0) {
                return $array[$key];
            }
        } elseif ($key == '') {
            return $array;
        } else {
            return 'N/A';
        }
    }
}

if (! function_exists('maritalStatuses')) {
    function maritalStatuses($key = null)
    {
        $array = [
            1 => 'অবিবাহিত',
            2 => 'বিবাহিত',
            3 => 'বিধবা/বিপত্নীক',
            4 => 'তালাকপ্রাপ্ত',
            5 => 'পৃথক',
            96 => 'অন্যান্য',
        ];

        if (is_numeric($key)) {
            if ($key == 0) {
                return '<span class="red">No Match!</span>';
            } else if ($key > 0) {
                return $array[$key];
            }
        } elseif ($key == '') {
            return $array;
        } else {
            return 'N/A';
        }
    }
}

if (! function_exists('highestEducation')) {
    function highestEducation($key = null)
    {
        $array = [            
            00 => 'কখনও স্কুল/মাদ্রাসায় যায়নি',
            1 => '১ম শ্রেণি পাশ',
            2 => '২য় শ্রেণি পাশ',
            3 => '৩য় শ্রেণি পাশ',
            4 => '৪র্থ শ্রেণি পাশ',
            5 => '৫ম শ্রেণি/পিইসি/ ইবতেদায়ী/সমমান',
            6 => '৬ষ্ঠ শ্রেণি পাশ',
            7 => '৭ম শ্রেণি পাশ',
            8 => '৮ম শ্রেণি/জেএসসি/ জেডিসি/সমমান',
            9 => '৯ম শ্রেণি পাশ',
            10 => 'এসএসসি/দাখিল/ও-লেভেল/সমমান',
            12 => 'এইচএসসি/আলিম/ এ-লেভেল/সমমান',
            15 => ' বিএ/বিএসসি/বিকম/ বিবিএ/ফাজিল (পাসকোর্স)',
            16 => 'বিএ/বিএসসি/ বিকম/বিবিএ (সম্মান)',
            17 => 'এমএ/এমএসসি/ এমকম/ এমবিএ/কামিল/ দাওরাহ ও তদূর্ধ্ব',
            18 => 'পিএইচডি',
            19 => 'এমবিবিএস/বিডিএস',
            20 => 'নার্সিং/মিডওয়াইফারি',
            21 => 'বিএসসি ও তদূর্ধ্ব ইঞ্জিনিয়ারিং',
            22 => 'ডিপ্লোমা',
            24 => 'উপানুষ্ঠানিক শিক্ষা',            
            66 => 'স্কুল/মাদ্রাসায় গিয়েছে তবে কোনো শ্রেণি পাশ করেনি',
            77 => 'প্লে/নার্সারি/কেজি/ প্রাক-প্রাথমিক শ্রেণি পাশ',
            96 => 'অন্যান্য।'
        ];

        if (is_numeric($key)) {
            if ($key == 0) {
                return '<span class="red">No Match!</span>';
            } else if ($key > 0) {
                return $array[$key];
            }
        } elseif ($key == '') {
            return $array;
        } else {
            return 'N/A';
        }
    }
}


if (! function_exists('occupationCodes')) {
    function occupationCodes($key = null)
    {
        $array = [            
            1 => 'কৃষিকাজ',
            2 => 'ব্যবসা/স্ব-নিয়োজিত',
            3 => 'সরকারি চাকুরি',
            4 => 'বেসরকারি চাকুরি',
            5 => 'কৃষি দিনমজুর/অকৃষি দিনমজুর',
            6 => 'অযান্ত্রিক রিক্সা চালক/ভ্যান চালনা',
            7 => 'অটো রিক্সা/ ইঞ্জিন ভ্যান/সিএনজি চালনা',
            8 => 'রাইড শেয়ারিং',
            9 => 'নির্মাণ শ্রমিক',
            10 => 'বেসরকারি ড্রাইভার',
            11 => 'সরকারি ড্রাইভার',
            12 => 'সড়ক/নৌযান হেলপার/সুপারভাইজার (বাস/ট্রাক ইত্যাদি)',
            13 => 'অধ্যয়নরত/ শিক্ষার্থী',
            14 => 'গৃহকর্মী',
            15 => 'কাজ খুঁজছেন',
            16 => 'কাজ করতে অক্ষম',
            17 => 'অবসরপ্রাপ্ত/বয়স্ক',
            18 => 'গৃহস্থালি কাজ (গৃহিনী)',
            19 => 'অবৈতনিক পারিবারীক সাহায্যকারী',
            20 => 'কোন কাজ করছে না',
            96 => 'অন্যান্য (উল্লেখ করুন)'
        ];

        if (is_numeric($key)) {
            if ($key == 0) {
                return '<span class="red">No Match!</span>';
            } else if ($key > 0) {
                return $array[$key];
            }
        } elseif ($key == '') {
            return $array;
        } else {
            return 'N/A';
        }
    }
}


if (! function_exists('canReadWrite')) {
    function canReadWrite($key = null)
    {
        $array = [            
            0 => 'কোনটিই পারে না',
            1 => 'শুধু পড়তে পারে',
            2 => 'শুধু লিখতে পারে',
            3 => 'পড়তে ও লিখতে উভয়ই পারে',
        ];

        if (is_numeric($key)) {
            if ($key == 0) {
                return '<span class="red">No Match!</span>';
            } else if ($key > 0) {
                return $array[$key];
            }
        } elseif ($key == '') {
            return $array;
        } else {
            return 'N/A';
        }
    }
}


if (! function_exists('livingHouse')) {
    function livingHouse($key = null)
    {
        $array = [
            11 => 'নিজস্ব বাড়ি',
            12 => 'ভাড়া বাড়ি',
            13 => 'ছেলের বাড়ি',
            14 => 'মেয়ের বাড়ি',
            15 => 'ভাইয়ের/বোনের বাড়ি',
            17 => 'আত্মীয়ের বাড়ি',
            18 => 'স্বামী/স্ত্রীর বাড়ি',
            19 => 'গুচ্ছগ্রাম / খাসজমি',
            96 => 'অন্যান্য',
        ];

        if (is_numeric($key)) {
            if ($key == 0) {
                return '<span class="red">No Match!</span>';
            } else if ($key > 0) {
                return $array[$key];
            }
        } elseif ($key == '') {
            return $array;
        } else {
            return 'N/A';
        }
    }
}

if (! function_exists('livingWith')) {
    function livingWith($key = null)
    {
        $array = [
            11 => 'স্বামী/স্ত্রী',
            12 => 'ছেলে',
            13 => 'মেয়ে',
            14 => 'ভাই/বোন',
            15 => 'নাতি / নাতনী',
            16 => 'পরিবারের সকল সদস্যের সাথে একসাথে',
            17 => 'আত্মীয়স্বজন',
            18 => 'একা',
            96 => 'অন্যান্য (নির্দিষ্ট করুন)',
        ];

        if (is_numeric($key)) {
            if ($key == 0) {
                return '<span class="red">No Match!</span>';
            } else if ($key > 0) {
                return $array[$key];
            }
        } elseif ($key == '') {
            return $array;
        } else {
            return 'N/A';
        }
    }
}

if (! function_exists('sleepingPlace')) {
    function sleepingPlace($key = null)
    {
        $array = [
            11 => 'শয়নকক্ষ',
            12 => 'বসার কক্ষ (ড্রয়িং রুম)',
            13 => 'করিডোর/বারান্দা',

            14 => 'রান্নাঘর',
            15 => 'ডাইনিং রুম',
            6 => 'অন্যান্য (নির্দিষ্ট করুন)',
        ];

        if (is_numeric($key)) {
            if ($key == 0) {
                return '<span class="red">No Match!</span>';
            } else if ($key > 0) {
                return $array[$key];
            }
        } elseif ($key == '') {
            return $array;
        } else {
            return 'N/A';
        }
    }
}

if (! function_exists('userRole')) {
    function userRole($key = null)
    {
        $array = [
            0 => 'User',
            1 => 'Team Admin',
            3 => 'Supervisor',
            4 => 'Admin',
            5 => 'Super Admin',
        ];

        if (is_numeric($key)) {
            if ($key == 0) {
                return '<span class="red">No Match!</span>';
            } else if ($key > 0) {
                return $array[$key];
            }
        } elseif ($key == '') {
            return $array;
        } else {
            return 'N/A';
        }
    }
}

	

    
























if (! function_exists('slugmaker')) {
    function slugmaker($slugAr, $devider = null)
    {
        $default_devider = ($devider != '') ? $devider : '_';
        $slug = '';
        if (!empty($slugAr)) {
            foreach ($slugAr as $vals) {
                $vals = str_replace(' ', '', trim($vals));
                $slug .= $default_devider . $vals . $default_devider;
            }
        }
        return $slug;
    }
}

if (! function_exists('fileIcon')) {
    function fileIcon($key = null)
    {
        if ($key != '') {
            if ($key == 'excel' || $key = 'xlsx') {
                return '<i class="fa fa-file-excel-o"></i>';
            } else  if ($key == 'pdf') {
                return '<i class="fa fa-file-pdf-o"></i>';
            } else  if ($key == 'word') {
                return '<i class="fa fa-file-word-o"></i>';
            }
        } else {
            return '<i class="fa fa-file"></i>';
        }
    }
}