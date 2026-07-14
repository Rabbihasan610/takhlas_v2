
@php
    $companyBoards = \App\Models\CompanyBorad::where('status', 1)->get();
@endphp

<section class="py-5">
    <div class="container text-center">
      <h2 class="text-primary fw-bold mb-2">@lang('COMPANY BOARDS')</h2>
      <p class="text-muted mb-5">@lang('MEMBERSHIP')</p>

      <div class="row g-4">
        @foreach ($companyBoards as $board)
        <div class="col-md-4">
          <div class="card h-100 border-0 custom-card bg-identity {{ $loop->iteration % 2 == 0 ? 'bg-growth' : 'bg-policy' }}">
            <div class="card-body">
              <h5 class="card-title fw-bold">{{ $board?->lang('title') }}</h5>
              <hr>
              <ul class="list-unstyled text-start mt-4">
                @foreach ($board?->details as $detail)
                <li><i class="text-primary bi bi-check"></i><span>{{ $detail?->lang('title') }}</span></li>
                @endforeach
              </ul>
            </div>
          </div>
        </div>
        @endforeach
      </div>
    </div>
  </section>

  @push('css')
  <style>
    .custom-card {
      border-radius: 10px;
      padding: 20px;
      transition: transform 0.3s ease;
      background-color: #F0FCFF;
    }

    .custom-card:hover {
      transform: translateY(-5px);
      background-color: #F0FCFF !important;
      box-shadow: 0 6px 7px rgba(0, 0, 0, 0.2);
      border-radius: 10px;
      transition: transform 0.3s ease;
    }

    .card-title {
      font-size: 1.25rem;
    }

    hr {
      opacity: 0.2;
    }

    .custom-card ul li {
        display: flex;
        align-items: center;
        font-size: 1rem;
        color: #333;
        padding: 10px 0px !important;
        line-height: 1.5;
    }

    .custom-card ul li i {
        font-size: 1.8rem;
        color: #00B4DB !important;
        margin-right: 10px;
        flex-shrink: 0;
    }

    .custom-card ul li span {
        font-size: 1rem;
        color: #333;
        line-height: 1.5;
        display: inline-block;
    }

    .bg-identity {
      background-color: #F0FCFF !important;
    }

    /* .bg-growth {
      background-color: #F0FCFF !important;
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
      border-radius: 10px;
      transition: transform 0.3s ease;
    } */

    .bg-policy {
      background-color: #F0FCFF !important;
    }
  </style>
  @endpush
