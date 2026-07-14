  <section class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-12 col-md-8 mx-auto">
                    <div class="register-form-head">
                        <h4>@lang('Record your data and submit your request for the service and more details')</h4>
                        <hr>
                    </div>
                    <form action="{{ route('request.submit') }}" method="post">
                        @csrf
                        <div class="row">
                            <div class="col-12 col-md-6">
                                <div class="form-group mb-3">
                                    <label for="" class="form-label">@lang('Mobile Number')</label>
                                    <input type="text" name="mobile" value="{{ old('mobile') }}" class="form-control  py-3" placeholder="@lang('Mobile Number')">
                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <div class="form-group mb-3">
                                    <label for="" class="form-label">@lang('Email')</label>
                                    <input type="text" name="email" value="{{ old('email') }}" class="form-control  py-3" placeholder="@lang('Email')">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <div class="form-group mb-3">
                                    <label for="" class="form-label">@lang('Address')</label>
                                    <input type="text" class="form-control py-3" name="address" value="{{ old('address') }}" id=""
                                        placeholder="@lang('Address')">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="address" class="form-label">@lang('Required Service')</label>
                                <select class="form-select form-control-lg py-3" name="required_service" aria-label="Default select example">
                                    <option selected>@lang('Individual psychological counseling for addiction treatment')</option>
                                    <option value="Psychological counseling for couples and families affected by addiction">
                                        @lang('Psychological counseling for couples and families affected by addiction')</option>
                                    <option
                                        value="Psychological counseling for children and adolescents affected by addiction">
                                        @lang('Psychological counseling for children and adolescents affected by addiction')</option>
                                    <option value="Treatment of drug and alcohol addiction">@lang('Treatment of drug and alcohol addiction')</option>
                                    <option value="Treatment of addiction to the Internet and games">@lang('Treatment of addiction to the Internet and games')
                                    </option>
                                </select>
                            </div>
                            <button type="submit" class="btn primary-btn">@lang('Submit Request')</button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </section>
