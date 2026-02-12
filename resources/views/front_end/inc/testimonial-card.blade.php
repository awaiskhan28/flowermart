  <div class="testimonial-item">
                        <div class="testimonial-author">
                            <div class="testimonial-author-img">
                                <img src="{{ asset($testimonial->user_image) }}" loading='lazy' alt="{{$testimonial->name}}" style="height: 70px;width:80px">
                            </div>
                            <div class="testimonial-author-info">
                                <h4>{{ $testimonial->name }}</h4>
                                <p>{{ $testimonial->designation }}</p>
                            </div>
                        </div>
                        <div class="testimonial-quote">
                            <p>
                                {{$testimonial->comment}}
                            </p>
                        </div>
                        <div class="testimonial-rate">
                            @for ($i=0;$i < $testimonial->rating;$i++)
                            <i class="fas fa-star"></i>
                                
                            @endfor
                            
                        </div>
                        <div class="testimonial-quote-icon"><img src="{{ asset('') }}front_end/assets/img/icon/quote.svg" alt=""></div>
                    </div>