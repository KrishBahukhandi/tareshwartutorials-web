@extends('layouts.public')

@section('title', 'Class 12 History Practice Sample | Rebels and the Raj')
@section('description', 'Try three original Class 12 History questions on the revolt of 1857. Read the marking guidance and model answers online or download a free printable PDF.')
@section('canonical', route('practice.history.sample'))

@section('content')
    <article class="practice-sample max-w-[820px] pb-14 print:pb-0">
        <div class="page-heading">
            <div class="mb-4 print:hidden">
                <a class="text-link" href="{{ route('notes.show', 212) }}">← Rebels and the Raj notes</a>
            </div>
            <h1>Rebels and the Raj practice sample</h1>
            <div class="metadata">
                <span>Class 12 History</span><span>Theme 10</span><span>25 minutes</span><span>15 marks</span>
            </div>
            <p class="summary">Answer the three questions first, then use the model answers and marking points to check your work.</p>
            <div class="mt-5 flex flex-wrap items-center gap-4 print:hidden">
                <a class="button" href="{{ route('practice.history.sample.download') }}"><x-icon name="download"/> Download free PDF</a>
                <a class="text-link" href="#answers">Go to model answers <x-icon name="arrow"/></a>
            </div>
        </div>

        <div class="revision">
            <section id="questions" aria-labelledby="questions-heading">
                <h2 id="questions-heading">Practice questions</h2>
                <h3>1. Short answer · 3 marks</h3>
                <p>Explain three ways the annexation of Awadh in 1856 helped build support for the revolt of 1857. Consider three different groups.</p>

                <h3>2. Source-based question · 4 marks</h3>
                <p class="takeaway"><strong>Practice passage.</strong> Imagine an official account that records the troops sent to a district and describes the destruction of a revenue office as a breakdown of order. In the same district, a rebel appeal asks landholders and cultivators to join the resistance and promises relief from heavy assessments. Both accounts describe unrest, but one is written for officials and the other is trying to win local support.</p>
                <ol>
                    <li>What factual detail could a historian check using the official account? <strong>(1)</strong></li>
                    <li>What does the appeal suggest about the grievance the rebels hoped to mobilise? <strong>(1)</strong></li>
                    <li>Explain one limitation of using the appeal as proof of popular support. Name a second kind of evidence that could help test that claim. <strong>(2)</strong></li>
                </ol>

                <h3>3. Long answer · 8 marks</h3>
                <p>How did shared networks and local grievances help the revolt of 1857 spread? Compare at least two centres and explain why evidence of contact does not prove that the whole uprising had a single command.</p>
                <p class="source">Original practice material aligned to Theme 10. <a href="https://cbseacademic.nic.in/web_material/CurriculumMain27/SecPart2/History_SecP2_2026-27.pdf#page=12">CBSE Class 12 History syllabus</a>.</p>
            </section>

            <section id="answers" aria-labelledby="answers-heading">
                <h2 id="answers-heading">Model answers and marking points</h2>
                <h3>1. Awadh after annexation · 3 marks</h3>
                <ul>
                    <li><strong>Court workers (1).</strong> Wajid Ali Shah’s removal ended royal patronage for many artisans, performers and court employees, giving them a reason to oppose Company rule.</li>
                    <li><strong>Taluqdars (1).</strong> The 1856 settlement reduced the estates and authority of many landholders. They could mobilise followers in an effort to recover their position.</li>
                    <li><strong>Sepoys (1).</strong> Many Bengal Army sepoys came from Awadh. The changes affected families in their home villages and linked civilian grievances to discontent in the regiments.</li>
                </ul>

                <h3>2. Reading the two accounts · 4 marks</h3>
                <ol>
                    <li><strong>1 mark.</strong> The historian could check which troops were sent to the district or when they arrived, for example by comparing dispatch records.</li>
                    <li><strong>1 mark.</strong> The promise to ease assessments suggests that the rebels saw heavy revenue demands as a shared grievance.</li>
                    <li><strong>2 marks.</strong> The appeal was meant to recruit people, so the promise alone shows whom the rebels wanted to persuade (1). A record of villagers sending supplies, sheltering fighters or joining the resistance could help establish actual participation (1).</li>
                </ol>

                <h3>3. Connections and local differences · 8 marks</h3>
                <p>The rising that began among sepoys became a wider rebellion when regimental contacts met local grievances. News travelled through letters and messengers. Family ties gave soldiers a connection to villagers, who could in turn supply or join the rebels.</p>
                <p>At Delhi, sepoys from Meerut sought Bahadur Shah Zafar’s backing. His title offered a common political authority. In Awadh, the loss of the court, disputes over land and ties between sepoys and village families helped sustain resistance. In Lucknow, Begum Hazrat Mahal rallied support in the name of Birjis Qadr.</p>
                <p>These centres shared opposition to Company rule and information could travel between them. Their leaders and priorities varied. Evidence of messages shows contact, while a single command would require evidence of orders followed across centres.</p>
                <p class="takeaway"><strong>Marking guide.</strong> Award 1 for the overall explanation, up to 2 for distinct links through which news or support spread, up to 3 for specific and compared examples, and up to 2 for explaining what contact shows and what evidence would establish central command.</p>
            </section>
        </div>

        <div class="mt-8 border-t border-(--line) pt-5 print:hidden">
            <p><strong>Class 12 History Part III practice pack · ₹199 planned price</strong></p>
            <p class="muted mt-2">The full pack is in preparation. This sample is free.</p>
            <a class="text-link mt-4" href="{{ route('notes.index', ['class' => 12, 'subject' => 'History']) }}">Browse free Class 12 History notes <x-icon name="arrow"/></a>
        </div>
    </article>
@endsection
