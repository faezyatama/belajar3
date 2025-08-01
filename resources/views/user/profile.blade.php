<style>
    .upload-box {
        border: 2px dashed #ccc;
        border-radius: 10px;
        padding: 30px;
        text-align: center;
        color: #333;
        cursor: pointer;
        transition: border-color 0.3s;
    }

    .upload-box:hover {
        border-color: #0d6efd;
    }

    .upload-box i {
        font-size: 48px;
        color: #0d6efd;
    }

    .form-label {
        font-weight: bold;
    }
</style>
<script src="https://kit.fontawesome.com/a2e8e6adcb.js" crossorigin="anonymous"></script>
<style>
    .section {
        border: 1px solid #ccc;
        border-radius: 8px;
        padding: 16px;
        margin-bottom: 12px;
        display: flex;
        align-items: flex-start;
        gap: 12px;
    }

    .section input[type="radio"] {
        margin-top: 6px;
    }

    .section.selected {
        border-color: #2563eb;
        background-color: #eff6ff;
    }

    .section:hover {
        cursor: pointer;
        background-color: #f9f9f9;
    }

    .section-title {
        font-weight: bold;
        margin-bottom: 6px;
    }

    .sectionusaha {
        display: block;
        border: 2px solid #ccc;
        border-radius: 10px;
        padding: 16px;
        margin-bottom: 15px;
        cursor: pointer;
        transition: all 0.3s ease;
        background-color: #fff;
    }

    .sectionusaha:hover {
        border-color: #28a745;
        background-color: #f8fff9;
    }

    .sectionusaha.selected {
        border-color: #28a745;
        background-color: #e9fbee;
        box-shadow: 0 0 10px rgba(40, 167, 69, 0.3);
    }

    .sectionusaha input[type="checkbox"] {
        display: none;
    }

    .sectionusaha-title {
        font-weight: bold;
        font-size: 1.1rem;
        color: #333;
        margin-bottom: 4px;
    }
</style>
<style>
    .stepper-container {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
    }

    .step {
        flex: 1 1 0;
        max-width: 60px;
        height: 60px;
        border-radius: 50%;
        background: #ddd;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 20px;
        color: white;
        position: relative;
        border: 2px solid #ccc;
        transition: background 0.3s;
    }

    .arrow {
        font-size: 24px;
        color: #999;
        margin: 0 5px;
    }

    .step.active-1 {
        background: #47853b;
    }

    .step.active-2 {
        background: #47853b;
    }

    .step.active-3 {
        background:  #47853b;
    }

    .step.active-4 {
        background:  #47853b;
    }

    .step.active-5 {
        background: #47853b;
    }

    @media (max-width: 768px) {
        .step {
            max-width: 45px;
            height: 45px;
            font-size: 16px;
        }

        .arrow {
            font-size: 20px;
        }
    }
</style>
@if ($data->status == 'SELESAI')
    <div class="row">
        <div class="col-md-7">
            <h2>Profile Koperasiku</h2>
            <span>{{ $data->nama }}</span><br>
            <span>{{ $data->kabupaten }} - {{ $data->provinsi }}</span>
        </div>
        <div class="col-md-5 text-right">
            <span>Status Koperasi</span><br>
            <button class="btn btn-lg btn-success"> <i class="fa fa-check"></i> Kop MP {{ $data->skema }}</button>
        </div>
    </div>
@else
    <div class="row">
        <div class="col-md-7">
            <h2>Atur Profile Koperasimu</h2>
            <span>Koperasi Desa / Kelurahan Merah Putih</span>
        </div>
        <div class="col-md-5 ">
            <div class="stepper-container" id="stepper">
                <div class="step"><span>1</span></div>
                <div class="arrow">&gt;</div>
                <div class="step"><span>2</span></div>
                <div class="arrow">&gt;</div>
                <div class="step"><span>3</span></div>
                <div class="arrow">&gt;</div>
                <div class="step"><span>4</span></div>
                <div class="arrow">&gt;</div>
                <div class="step"><span>5</span></div>
            </div>
        </div>

    </div>
@endif
@if ($data->status == 'SELESAI')
    @include('user.kopdes.tab6-finish')
@else
    <br>
    @if ($data->step <= 1)
        <div id="divskema" style="display: block">
            @include('user.kopdes.tab1-skema')
        </div>
    @endif

    @if ($data->step <= 2)
        <div id="divkop" style="display: none">
            @include('user.kopdes.tab2-datakoperasi')
        </div>
    @endif

    @if ($data->step <= 3)
        <div id="divjenisusaha" style="display: none">
            @include('user.kopdes.tab3-jenisusaha')
        </div>
    @endif


    @if ($data->step <= 4)
        <div id="divba" style="display: none">
            @include('user.kopdes.tab4-beritaacara')
        </div>
    @endif


    @if ($data->step <= 5)
        <div id="divnotaris" style="display: none">
            @include('user.kopdes.tab5-notaris')
        </div>
    @endif
@endif


<script>
    function selectOption(selectedLabel) {
        const allSections = document.querySelectorAll('.section');
        allSections.forEach(section => section.classList.remove('selected'));
        selectedLabel.classList.add('selected');
        selectedLabel.querySelector('input[type="radio"]').checked = true;
    }

    function selectOptionUsaha(selectedLabel) {
        const checkbox = selectedLabel.querySelector('input[type="checkbox"]');

        // toggle checked status
        checkbox.checked = !checkbox.checked;

        // toggle selected class (visual)
        if (checkbox.checked) {
            selectedLabel.classList.add('selected');
        } else {
            selectedLabel.classList.remove('selected');
        }
    }
</script>

<script>
    function setStep(stepNumber) {
        const stepper = document.getElementById('stepper');
        const steps = stepper.querySelectorAll('.step');

        steps.forEach((step, index) => {
            step.className = 'step'; // reset dulu
            if (index < stepNumber) {
                step.classList.add(`active-${index + 1}`);
            }
        });
    }


    var st = intVal('{{ $data->step }}');
    setStep(st);


    if (st == 1) {
        document.getElementById('divskema').style = 'display:block;'

    }
    if (st == 2) {
        document.getElementById('divkop').style = 'display:block;'
    }
    if (st == 3) {
        document.getElementById('divjenisusaha').style = 'display:block;'
    }
    if (st == 4) {
        document.getElementById('divba').style = 'display:block;' 
    }
    if (st == 5) {
        document.getElementById('divnotaris').style = 'display:block;'
    }
</script>
