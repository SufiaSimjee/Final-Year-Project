@extends('layouts.admin_master')

@section('content')
<main class="container-md mx-auto my-5">
    <h1 class="text-center mb-5">Privacy Policy</h1>

    {{-- Language Tabs --}}
    <ul class="nav nav-pills justify-content-center mb-4" id="langTab" role="tablist">
        <li class="nav-item me-2">
            <button class="nav-link active" id="english-tab" data-bs-toggle="tab" data-bs-target="#english" type="button" role="tab" aria-controls="english" aria-selected="true">
                English
            </button>
        </li>
        <li class="nav-item">
            <button class="nav-link" id="myanmar-tab" data-bs-toggle="tab" data-bs-target="#myanmar" type="button" role="tab" aria-controls="myanmar" aria-selected="false">
                Myanmar
            </button>
        </li>
    </ul>

    {{-- Tab Content --}}
    <div class="tab-content mx-auto" style="max-width: 800px;">

        {{-- English Tab --}}
        <div class="tab-pane fade show active" id="english" role="tabpanel" aria-labelledby="english-tab">
            <section class="mb-5">
                <p class="fs-6 mb-4 text-center">
                    This Privacy Policy explains how 
                    <strong>Zaw Min Mobile Inventory Management System</strong> collects, uses, and protects information.
                    By using this system, you agree to the practices described below.
                </p>
            </section>

            <section class="mb-5">
                <h4 class="fs-5 mb-3 text-center">1. Information We Collect</h4>
                <ul class="fs-6">
                    <li>🧑 <strong>User Information:</strong> Name, email, and login credentials.</li>
                    <li>📦 <strong>Inventory Data:</strong> Products, stock levels, suppliers, and sales data.</li>
                    <li>🔍 <strong>System Usage:</strong> Actions performed for security and auditing purposes.</li>
                </ul>
            </section>

            <section class="mb-5">
                <h4 class="fs-5 mb-3 text-center">2. How We Use Your Information</h4>
                <ul class="fs-6">
                    <li>📊 To manage and monitor inventory and stock levels efficiently.</li>
                    <li>📝 To generate reports and summaries for better store management.</li>
                    <li>🔒 To ensure secure login and prevent unauthorized access.</li>
                    <li>📣 To communicate important updates regarding the system.</li>
                </ul>
            </section>

            <section class="mb-5">
                <h4 class="fs-5 mb-3 text-center">3. Data Protection</h4>
                <p class="fs-6">
                    We implement appropriate technical and organizational measures to safeguard data.
                    Access is restricted to authorized users only. Data is stored securely and never shared outside Zaw Min Mobile without consent.
                </p>
            </section>

            <section class="mb-5">
                <h4 class="fs-5 mb-3 text-center">4. Your Rights</h4>
                <ul class="fs-6">
                    <li>👁️ You can request access to your information stored in the system.</li>
                    <li>✏️ You can request correction or deletion of personal information.</li>
                    <li>📧 Contact the system administrator for questions or concerns about your data.</li>
                </ul>
            </section>

            <section class="mb-5">
                <h4 class="fs-5 mb-3 text-center">5. Changes to This Policy</h4>
                <p class="fs-6">
                    Zaw Min Mobile may update this Privacy Policy from time to time. Changes will be communicated through the system. It is your responsibility to review this page periodically.
                </p>
            </section>
        </div>

        {{-- Myanmar Tab --}}
        <div class="tab-pane fade" id="myanmar" role="tabpanel" aria-labelledby="myanmar-tab">
            <section class="mb-5 fs-6 text-center">
                <p class="mb-4">
                    ဤပုဂ္ဂိုလ်ရေးမူဝါဒသည် <strong>Zaw Min Mobile Inventory Management System</strong> မှ အချက်အလက်များကို စုဆောင်း၊ အသုံးပြုနှင့် ကာကွယ်သည့် နည်းလမ်းများကို ရှင်းလင်းပြသသည်။ 
                    စနစ်ကို အသုံးပြုခြင်းဖြင့် ဤမူဝါဒတွင်ဖော်ပြထားသည့် အခြေအနေများနှင့် သဘောတူကြောင်း သင် သဘောတူပါသည်။
                </p>
            </section>

            <section class="mb-5">
                <h4 class="fs-5 mb-3 text-center">၁။ ကျွန်ုပ်တို့စုဆောင်းသောအချက်အလက်များ</h4>
                <ul class="fs-6">
                    <li>🧑 <strong>အသုံးပြုသူအချက်အလက်များ:</strong> အမည်၊ အီးမေးလ်၊ ဝင်ရောက်ခွင့်အချက်အလက်များ။</li>
                    <li>📦 <strong>ကုန်ပစ္စည်းစီမံခန့်ခွဲမှုအချက်အလက်များ:</strong> ကုန်ပစ္စည်းများ၊ စတော့အလက်များ၊ ပေးသွင်းသူများနှင့် အရောင်းအချက်အလက်များ။</li>
                    <li>🔍 <strong>စနစ်အသုံးပြုမှုအချက်အလက်များ:</strong> လုံခြုံရေးနှင့် စစ်ဆေးမှုအတွက် စနစ်တွင် လုပ်ဆောင်သည့် လှုပ်ရှားမှုများ။</li>
                </ul>
            </section>

            <section class="mb-5">
                <h4 class="fs-5 mb-3 text-center">၂။ ကျွန်ုပ်တို့သင့်အချက်အလက်များကို ဘယ်လိုအသုံးပြုပါသလဲ</h4>
                <ul class="fs-6">
                    <li>📊 စတော့အလက်နှင့် ကုန်ပစ္စည်းများကို ထိရောက်စွာ စီမံခန့်ခွဲရန်။</li>
                    <li>📝 အစီရင်ခံစာများနှင့် အကျဉ်းချုပ်များကို ထုတ်ရန်။</li>
                    <li>🔒 လုံခြုံရေးနှင့် အတည်ပြုမဟုတ်သော ဝင်ရောက်မှုကို ကာကွယ်ရန်။</li>
                    <li>📣 စနစ်နှင့်ပတ်သက်သည့် အရေးကြီးသော အသိပေးချက်များ ပေးပို့ရန်။</li>
                </ul>
            </section>

            <section class="mb-5">
                <h4 class="fs-5 mb-3 text-center">၃။ သင့်အချက်အလက်များကို ဘယ်လိုကာကွယ်ပါသလဲ</h4>
                <p class="fs-6">
                    အချက်အလက်များကို လုံခြုံစွာ သိမ်းဆည်းထားပြီး ခွင့်ပြုထားသောအသုံးပြုသူများသာ ဝင်ရောက်နိုင်ပါသည်။ 
                    သင့်အချက်အလက်များကို အခြားသူများနှင့် မမျှဝေပါ။
                </p>
            </section>

            <section class="mb-5">
                <h4 class="fs-5 mb-3 text-center">၄။ သင့်အခွင့်အရေးများ</h4>
                <ul class="fs-6">
                    <li>👁️ စနစ်ထဲရှိ သင့်အချက်အလက်များကို ကြည့်ရှုနိုင်ပါသည်။</li>
                    <li>✏️ လိုအပ်ပါက သင့်အချက်အလက်များကို ပြုပြင်သို့မဟုတ် ဖျက်နိုင်ပါသည်။</li>
                    <li>📧 သင့်အချက်အလက်နှင့်ပတ်သက်၍ မေးခွန်းရှိပါက စနစ်အုပ်ချုပ်သူထံ ဆက်သွယ်နိုင်ပါသည်။</li>
                </ul>
            </section>

            <section class="mb-5">
                <h4 class="fs-5 mb-3 text-center">၅။ မူဝါဒပြောင်းလဲမှုများ</h4>
                <p class="fs-6">
                    Zaw Min Mobile သည် ဤမူဝါဒကို အချိန်နှင့်အမျှ ပြင်ဆင်နိုင်ပါသည်။ ပြောင်းလဲမှုများကို စနစ်မှ အသုံးပြုသူများထံ အသိပေးပါမည်။ 
                    မူဝါဒကို အချိန်နှင့်အမျှ ကြည့်ရှုရန် သင့်တာဝန်ဖြစ်ပါသည်။
                </p>
            </section>
        </div>

    </div>
</main>
@endsection
