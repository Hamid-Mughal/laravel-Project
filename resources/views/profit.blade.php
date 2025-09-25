<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Page</title>

    {{-- Bootstrap links --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    {{-- Custom CSS --}}
 <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
</head>
<body>

      @include('layouts.header')

      {{-- bg-themes  --}}
      @include('layouts.slidebar')

  <main id="profitTab">
    <div class="container mt-5">
      <h3 class="text-center text-warning mb-3 opacity-75">Position Level and Income</h3>
    <p class="currency-pill ms-4 ms-sm-2 mb-0">Currency Unit (PKR)</p>

  <div class="profit-card  p-3  p-sm-1 rounded-3 my-5 phpcustom-profit-card">
  <div class="table-wrap overflow-auto p-sm-1 ">
    <table class="table  profit-table ">
      <thead>
        <tr>
          <th>Position Level</th>
          <th>Job Security</th>
          <th>Number of Tasks</th>
          <th>Unit Price</th>
          <th>Daily Income</th>
          <th>Monthly Income</th>
          <th>Annual Income</th>
        </tr>
      </thead>
      <tbody>
        <tr><td>Intern</td><td>0</td><td>5</td><td>26</td><td>130</td><td>___</td><td>___</td></tr>
        <tr><td>P1</td><td>3900</td><td>5</td><td>26</td><td>130</td><td>3900</td><td>47450</td></tr>
        <tr><td>P2</td><td>18000</td><td>10</td><td>62</td><td>620</td><td>18600</td><td>226300</td></tr>
        <tr><td>P3</td><td>52000</td><td>20</td><td>93</td><td>1860</td><td>55800</td><td>678900</td></tr>
        <tr><td>P4</td><td>120000</td><td>30</td><td>145</td><td>4350</td><td>130500</td><td>1587750</td></tr>
        <tr><td>P5</td><td>250000</td><td>50</td><td>210</td><td>10500</td><td>315000</td><td>3832500</td></tr>
        <tr><td>P6</td><td>550000</td><td>60</td><td>350</td><td>21000</td><td>630000</td><td>7665000</td></tr>
        <tr><td>P7</td><td>1100000</td><td>80</td><td>720</td><td>57600</td><td>1728000</td><td>21024000</td></tr>
        <tr><td>P8</td><td>2200000</td><td>100</td><td>1300</td><td>130000</td><td>3900000</td><td>47450000</td></tr>
        <tr><td>P9</td><td>4200000</td><td>120</td><td>2000</td><td>240000</td><td>7200000</td><td>87600000</td></tr>
        <tr><td>P10</td><td>7000000</td><td>150</td><td>2800</td><td>420000</td><td>12600000</td><td>153300000</td></tr>
      </tbody>
    </table>
  </div>
</div>

    <div class="p-3 text-light custom-profit-card">
       <div class="vip-info-card mb-3">
    <h5 class="fw-bold text-white">Intern</h5>
    <p>
      Interns do not need a work deposit, and can receive tasks per day.  
      The income for each task is <strong>26 PKR</strong>, and <strong>130 PKR</strong> can be obtained per day.  
      The internship period is <strong>4 days</strong>.
    </p>
  </div>

  <!-- P1 -->
  <div class="vip-info-card mb-3">
    <h5 class="fw-bold text-white">P1</h5>
    <p class="text=white"> 
      The job deposit for P1 is <strong>3,900 PKR</strong>.  
      There are 5 tasks every day, and the income of each task is <strong>26 PKR</strong>,  
      so the daily income is <strong>130 PKR</strong>,  
      the monthly income is <strong>3,900 PKR</strong>,  
      and the annual income is <strong>47,450 PKR</strong>.  
      The validity period of this job is <strong>1 year</strong>.
    </p>
  </div>

  <!-- P2 -->
  <div class="vip-info-card mb-3">
    <h5 class="fw-bold text-white">P2</h5>
    <p class="text=white">
      The job deposit for P2 is <strong>16,000 PKR</strong>.  
      There are 10 tasks every day, and the income of each task is <strong>62 PKR</strong>,  
      so the daily income is <strong>620 PKR</strong>,  
      the monthly income is <strong>18,600 PKR</strong>,  
      and the annual income is <strong>226,300 PKR</strong>.  
      The validity period of this job is <strong>1 year</strong>.
    </p>
  </div>

  <!-- P3 -->
  <div class="vip-info-card mb-3">
    <h5 class="fw-bold text-white">P3</h5>
    <p class="text=white">
      The job deposit for P3 is <strong>52,000 PKR</strong>.  
      There are 20 tasks every day, and the income of each task is <strong>93 PKR</strong>,  
      so the daily income is <strong>1860 PKR</strong>,  
      the monthly income is <strong>55,800 PKR</strong>,  
      and the annual income is <strong>678,900 PKR</strong>.  
      The validity period of this job is <strong>1 year</strong>.
    </p>
  </div>

  <!-- P4 -->
  <div class="vip-info-card mb-3">
    <h5 class="fw-bold text-white">P4</h5>
    <p class="text=white">
      The job deposit for P4 is <strong>120,000 PKR</strong>.  
      There are 30 tasks every day, and the income of each task is <strong>145 PKR</strong>,  
      so the daily income is <strong>4350 PKR</strong>,  
      the monthly income is <strong>130,500 PKR</strong>,  
      and the annual income is <strong>1,587,750 PKR</strong>.  
      The validity period of this job is <strong>1 year</strong>.
    </p>
  </div>
    <!-- P5 -->
  <div class="vip-info-card mb-3">
    <h5 class="fw-bold text-white">P5</h5>
    <p class="text=white">
      The job deposit for P4 is <strong>120,000 PKR</strong>.  
      There are 30 tasks every day, and the income of each task is <strong>145 PKR</strong>,  
      so the daily income is <strong>4350 PKR</strong>,  
      the monthly income is <strong>130,500 PKR</strong>,  
      and the annual income is <strong>1,587,750 PKR</strong>.  
      The validity period of this job is <strong>1 year</strong>.
    </p>
  </div>
    <!-- P6 -->
  <div class="vip-info-card mb-3">
    <h5 class="fw-bold text-white">P6</h5>
    <p class="text=white">
      The job deposit for P4 is <strong>120,000 PKR</strong>.  
      There are 30 tasks every day, and the income of each task is <strong>145 PKR</strong>,  
      so the daily income is <strong>4350 PKR</strong>,  
      the monthly income is <strong>130,500 PKR</strong>,  
      and the annual income is <strong>1,587,750 PKR</strong>.  
      The validity period of this job is <strong>1 year</strong>.
    </p>
  </div>
    <!-- P7 -->
  <div class="vip-info-card mb-3">
    <h5 class="fw-bold text-white">P7</h5>
    <p class="text=white">
      The job deposit for P4 is <strong>120,000 PKR</strong>.  
      There are 30 tasks every day, and the income of each task is <strong>145 PKR</strong>,  
      so the daily income is <strong>4350 PKR</strong>,  
      the monthly income is <strong>130,500 PKR</strong>,  
      and the annual income is <strong>1,587,750 PKR</strong>.  
      The validity period of this job is <strong>1 year</strong>.
    </p>
  </div>
    <!-- P8 -->
  <div class="vip-info-card mb-3">
    <h5 class="fw-bold text-white">P8</h5>
    <p class="text=white">
      The job deposit for P4 is <strong>120,000 PKR</strong>.  
      There are 30 tasks every day, and the income of each task is <strong>145 PKR</strong>,  
      so the daily income is <strong>4350 PKR</strong>,  
      the monthly income is <strong>130,500 PKR</strong>,  
      and the annual income is <strong>1,587,750 PKR</strong>.  
      The validity period of this job is <strong>1 year</strong>.
    </p class="text=white">
  </div>
    <!-- P9 -->
  <div class="vip-info-card mb-3">
    <h5 class="fw-bold text-white">P9</h5>
    <p class="text=white">
      The job deposit for P4 is <strong>120,000 PKR</strong>.  
      There are 30 tasks every day, and the income of each task is <strong>145 PKR</strong>,  
      so the daily income is <strong>4350 PKR</strong>,  
      the monthly income is <strong>130,500 PKR</strong>,  
      and the annual income is <strong>1,587,750 PKR</strong>.  
      The validity period of this job is <strong>1 year</strong>.
    </p>
  </div>
    <!-- P10 -->
  <div class="vip-info-card mb-3">
    <h5 class="fw-bold text-white">P10</h5>
    <p class="text=white">
      The job deposit for P4 is <strong>120,000 PKR</strong>.  
      There are 30 tasks every day, and the income of each task is <strong>145 PKR</strong>,  
      so the daily income is <strong>4350 PKR</strong>,  
      the monthly income is <strong>130,500 PKR</strong>,  
      and the annual income is <strong>1,587,750 PKR</strong>.  
      The validity period of this job is <strong>1 year</strong>.
    </p>
  </div>
    </div>
    </div>
  <div class="mx-5 mx-sm-1 mx-sm-custom opacity-75">
  <div class="container-sm">
    <div class="row">
      <div class="col">

        <!-- Section 1 -->
        <p class="mx-5 mx-sm-1 px-2 px-sm-0 text-white">
          <b class="text-warning">The Following are the instructions for referral rewards:</b>
        </p>
        <div class="px-2 px-sm-0">
          <p class="mx-5 mx-sm-1 text-white">
            <b>
              For example, if you are at P1 and recommend subordinate A to become P1, 
              you can get an invitation reward of 312PKR. If your A-level employee 
              recommends subordinate B to become P1, you can get 117PKR. If your 
              B-level employee recommends subordinate C to become P1, you can get 39PKR.
            </b>
          </p>
        </div>

        <!-- Section 2 -->
        <p class="mx-5 mx-sm-1 px-2 px-sm-0">
          <b class="text-warning">Give examples (key points)</b>
        </p>
        <div class=" px-2 px-sm-0">
          <p class="mx-5 mx-sm-1 text-white">
            <b>If you are at P1 level and recommend subordinate A becomes P2, 
              you will receive only 8% of the P1 (312PKR) invitation reward.</b>
          </p>
          <p class="mx-5 mx-sm-1 text-white">
            <b>If you are a P4 member and recommend subordinate A to become P4, 
              you will receive 8% of the P4 invitation reward (9600PKR).</b>
          </p>
          <p class="mx-5 mx-sm-1 text-white">
            <b>Therefore, if you invite a subordinate with a higher level than you, 
              you can only get 8% of the invitation reward of the current level.</b>
          </p>
          <p class="mx-5 mx-sm-1 text-white">
            <b>As you gain higher membership levels, you can earn higher invitation rewards. 
              This will greatly increase your income.</b>
          </p>
        </div>

      </div>
    </div>
  </div>
</div>

    <br><br><br><br>
  </main>


    
@include('layouts.footer')
</body>
</html>
