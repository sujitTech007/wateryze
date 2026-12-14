@php($visibleFaqs = $preview ? array_slice($faqs, 0, 4) : $faqs)

<section class="faq-section">
    <div class="auto-container">
      
<div class="text-center mb-5">
    <span class="badge primary-bg-color bg-opacity-10 text-white px-3 py-2">
        <i class="fas fa-circle-question me-2"></i>
        WATERYZE SUPPORT
    </span>

    <h2 class="fw-bold text-dark mb-3">
        {{ $preview ? 'How Can We Help You?' : 'Frequently Asked Questions' }}
    </h2>

    <p class="text-muted mb-0 mx-auto" style="max-width: 650px;">
        Find answers to common questions about our water treatment solutions,
        chemical subscriptions, monitoring services, and support.
    </p>
</div>


        
<div class="row justify-content-center">
    <div class="col-lg-10">

        <div class="accordion" id="faqAccordion">

            @foreach ($visibleFaqs as $faq)
                <div class="accordion-item border-0 shadow-sm rounded-3 mb-3 overflow-hidden">

                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed fw-semibold bg-white py-4"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#faqAnswer{{ $loop->index }}"
                                aria-expanded="false"
                                aria-controls="faqAnswer{{ $loop->index }}">

                            <i class="fas fa-circle-question text-primary me-3"></i>

                            {{ $faq['question'] }}

                            <i class="fas fa-chevron-down ms-auto faq-icon text-muted small"></i>
                        </button>
                    </h2>

                    <div id="faqAnswer{{ $loop->index }}"
                         class="accordion-collapse collapse"
                         data-bs-parent="#faqAccordion">

                        <div class="accordion-body text-muted pt-0 pb-4 ps-5">
                            {{ $faq['answer'] }}
                        </div>

                    </div>
                </div>
            @endforeach

        </div>

        @if ($preview)
            <div class="text-center mt-4">
                <a href="{{ route('faq') }}" class="theme-btn style-two">
                    <i class="fas fa-list-ul me-2"></i> View All FAQs
                </a>
            </div>
        @else
            <div class="text-center mt-4">
                <p class="text-muted mb-0">
                    Still have a question?
                    <a href="{{ route('contact') }}" class="fw-semibold text-primary text-decoration-none">
                        Contact Our Team <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                </p>
            </div>
        @endif

    </div>
</div>


    </div>
</section>
