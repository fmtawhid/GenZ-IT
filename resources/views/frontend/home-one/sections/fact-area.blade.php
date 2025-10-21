<section class="fact__area">
  <div class="container">
      <div class="fact__inner-wrap">
          <div class="row">
              <div class="col-lg-3 col-sm-6">
                  <div class="fact__item">
                      <h2 class="count"><span class="odometer" data-count="{{ $counter?->total_student_count }}"></span>+</h2>
                      <p>{{$counter?->item_one}}</p>
                  </div>
              </div>
              <div class="col-lg-3 col-sm-6">
                  <div class="fact__item">
                      <h2 class="count"><span class="odometer" data-count="{{ $counter?->total_instructor_count }}"></span>+</h2>
                      <p>{{$counter?->item_two}}</p>
                  </div>
              </div>
              <div class="col-lg-3 col-sm-6">
                  <div class="fact__item">
                      <h2 class="count"><span class="odometer" data-count="{{ $counter?->total_courses_count }}"></span>+</h2>
                      <p>{{$counter?->item_three}}</p>
                  </div>
              </div>
              <div class="col-lg-3 col-sm-6">
                  <div class="fact__item">
                      <h2 class="count"><span class="odometer" data-count="{{ $counter?->total_awards_count }}"></span>+</h2>
                      <p>{{$counter?->item_four}}</p>
                  </div>
              </div>
          </div>
      </div>
  </div>
</section>