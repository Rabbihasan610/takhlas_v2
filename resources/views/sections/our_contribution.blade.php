@php
    $locale = app()->getLocale() ?? 'en';
    $our_contribute_content = getContent('projects.content', true);
    $contributes = \App\Models\Project::where('status', 1)
      //  ->orderBy('order_id', 'asc')
       // ->latest()
        ->get();
@endphp

 
 
 <section class="stablish-section py-5">
    <div class="container">
        <div class="row">
            @foreach ($contributes as $item)
            <div class="col-12 col-sm-6 col-md-4 col-lg-3 pb-4">
                <div class="stablished-box">
                    <div class="stablished-photo">
                        <a href="{{$item->link ?? 'javascript:void(0)'}}" {{$item->link ? 'target="_blank"' : ''}}>
                            <img src="{{getImage(getFilePath('projects') . '/'. getFileName($item->image))}}" alt="">
                        </a>
                    </div>
                    <h5>
                        @if ($locale == 'en')
                            {{$item->title}}
                        @elseif($locale == 'ar')
                            {{$item->title_ar}}
                        @endif
                    </h5>

                    <p>
                        @if ($locale == 'en')
                            {{$item->description}}
                        @elseif($locale == 'ar')
                            {{$item->description_ar}}
                        @endif
                    </p>
                </div>
            </div>
            @endforeach
        </div>
        
        <!--<div class="d-flex justify-content-center">-->
        <!--    <a href="{{ route('project') }}" class="btn btn-primary">{{ __('See More') }}</a>-->
        <!--</div>-->

    </div>
</section>


@push('css')
    <style>
        .stablish-section{
            background: #2D0051;
        }
        .stablished-box{
            background: #401067;
            box-shadow: 0px 15px 30px rgba(0, 0, 0, 0.15);
            border-radius: 10px;
            padding: 20px;
            height: 100%;
        }
        .stablished-box h5{
            font-weight: 700;
            font-size: 20px;
            line-height: 30px;
            color: #D3D3D3;
        }
        .stablished-box p{
            color: #ffffff;
            font-weight: 500;
        }
        .stablished-photo{
            background: #D3D3D3;
            text-align: center;
            border-radius: 10px;
            margin-bottom: 15px;
        }
        .stablished-photo a{
            width: 100%;
        }
          .stablished-photo a img{
            width: 100%;
            height:200px;
        }
    </style>
@endpush