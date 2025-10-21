<section class="faq__area">
  <div class="container">
      <div class="row align-items-center">
          <div class="col-lg-6">
              <div class="faq__img-wrap tg-svg">
                 {{-- <div class="faq__round-text">
                      <div class="curved-circle {{ getSessionLanguage() == 'en' ? '' : 'd-none' }}">
                          * {{ __('Education') }} * {{ __('System ') }} * {{ __('can') }} * {{ __('Make ') }} * {{ __('Change ') }} *
                      </div>
                  </div> --}}
                  <div class="">
                      <img src="{{ asset($faqSection->image) }}" alt="img">
                      
                  </div>
              </div>
          </div>
          <div class="col-lg-6">
              <div class="faq__content">
                  <div class="section__title pb-10">
                      {{-- <span class="sub-title">{{ __('FAQ') }}</span> --}}
                      <h2 class="title">FAQ</h2>
                  </div>
                  <p>{!! clean(processText($faqSection->translation?->sub_title)) !!}</p>
                  <div class="faq__wrap">
                      <div class="accordion py-5" id="accordionExample">
                        @foreach($faqs as $faq)
                          <div class="accordion-item">
                              <h2 class="accordion-header">
                                  <button class="accordion-button {{ $loop->first ? '' : 'collapsed' }}" type="button" data-bs-toggle="collapse"
                                      data-bs-target="#collapse{{ $faq->id }}" aria-expanded="true"
                                      aria-controls="collapse{{ $faq->id }}">
                                      {{ $faq->translation?->question }}
                                  </button>
                              </h2>
                              <div id="collapse{{ $faq->id }}" class="accordion-collapse collapse {{ $loop->first ? 'show' : '' }}"
                                  data-bs-parent="#accordionExample">
                                  <div class="accordion-body">
                                      <p>
                                        {{ $faq->translation?->answer }}
                                      </p>
                                  </div>
                              </div>
                          </div>
                        @endforeach
                      </div>
                  </div>
              </div>
          </div>
      </div>
  </div>
</section>