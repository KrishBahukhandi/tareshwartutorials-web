@extends('layouts.public')

@section('title', 'Class 10 Consumer Rights Project Worksheet')
@section('description', 'Plan your CBSE Class 10 Consumer Rights project with a research question, a label comparison example, an evidence table and a printable worksheet.')
@section('canonical', route('projects.consumer-rights'))

@section('content')
    <article class="practice-sample max-w-[820px] pb-14 print:pb-0">
        <div class="page-heading">
            <div class="mb-4 print:hidden">
                <a class="text-link" href="{{ route('notes.show', 58) }}">← Consumer Rights notes</a>
            </div>
            <h1>Consumer Rights project worksheet</h1>
            <div class="metadata">
                <span>Class 10 Social Science</span><span>CBSE project work, 2026–27</span>
            </div>
            <div class="mt-5 print:hidden">
                <a class="button" href="{{ route('projects.consumer-rights.download') }}"><x-icon name="download"/> Download free worksheet PDF</a>
            </div>
        </div>

        <div class="revision">
            <section aria-labelledby="comparison-heading">
                <h2 id="comparison-heading">Compare two product labels</h2>
                <p><strong>Research question.</strong> How clearly do two packets show the information a shopper needs to compare their value?</p>
                <p>Pick two similar products, such as two packs of the same type of biscuits. You can use packaging from home. Record what each label actually says and leave names, addresses and payment details out of your project.</p>
                <p class="takeaway"><strong>Worked example.</strong> A 200 g pack at ₹60 costs ₹30 per 100 g. A 300 g pack at ₹84 costs ₹28 per 100 g. To find the price per 100 g, divide the price by the weight in grams and multiply by 100.</p>

                <h3>Record your evidence</h3>
                <table>
                    <thead><tr><th scope="col">Detail</th><th scope="col">Product A</th><th scope="col">Product B</th></tr></thead>
                    <tbody>
                        <tr><th scope="row">Product and pack size</th><td></td><td></td></tr>
                        <tr><th scope="row">Price and net quantity</th><td></td><td></td></tr>
                        <tr><th scope="row">Price per 100 g</th><td></td><td></td></tr>
                        <tr><th scope="row">Best-before date or another useful detail</th><td></td><td></td></tr>
                    </tbody>
                </table>

                <h3>Explain your finding</h3>
                <ol>
                    <li>Which product cost less per 100 g? Show your calculation.</li>
                    <li>Which label was easier to use? Give one specific example and link it to the right to be informed.</li>
                    <li>Write one suggestion for shoppers and list the labels or listings you used.</li>
                </ol>
                <div aria-hidden="true" class="hidden print:block">
                    <div class="h-6 border-b border-(--line)"></div>
                    <div class="h-6 border-b border-(--line)"></div>
                    <div class="h-6 border-b border-(--line)"></div>
                </div>
                <p class="source"><strong>Before submitting.</strong> Check that you included your question, your own evidence, both calculations, a conclusion and your sources. Follow your teacher’s instructions. <a href="https://cbseacademic.nic.in/web_material/CurriculumMain27/SecPart1/SocialScience_SecP1X_2026-27.pdf#page=2">CBSE Class 10 Social Science syllabus</a>.</p>
            </section>
        </div>
    </article>
@endsection
