@extends('layouts.public')

@section('title', 'Free Class 12 History Practice Pack | Themes in Indian History Part III')
@section('description', 'Practise all four CBSE Class 12 History Part III themes with 24 chapter questions, a timed set, model answers and a free printable PDF.')
@section('canonical', route('practice.history.part-three'))

@section('content')
    <article class="practice-sample history-practice max-w-[820px] pb-14 print:pb-0">
        <div class="page-heading">
            <div class="mb-4 print:hidden">
                <a class="text-link" href="{{ route('notes.index', ['class' => 12, 'subject' => 'History']) }}">← Class 12 History notes</a>
            </div>
            <h1>Class 12 History Part III practice pack</h1>
            <div class="metadata">
                <span>CBSE Themes 9–12</span><span>24 chapter questions</span><span>25-mark timed set</span>
            </div>
            <p class="summary">Practise short, source-based and long answers across all four Part III themes. Use the model answers and marking points to check your work.</p>
            <div class="mt-5 flex flex-wrap items-center gap-4 print:hidden">
                <a class="button" href="{{ route('practice.history.part-three.download') }}"><x-icon name="download"/> Download free practice PDF</a>
                <a class="text-link" href="#timed-set">Go to the timed set <x-icon name="arrow"/></a>
            </div>
        </div>

        <div class="revision">
            <nav aria-label="Practice pack contents" class="mb-8 print:hidden">
                <ul>
                    <li><a href="#theme-9">9. Colonialism and the Countryside</a></li>
                    <li><a href="#theme-10">10. Rebels and the Raj</a></li>
                    <li><a href="#theme-11">11. Mahatma Gandhi and the Nationalist Movement</a></li>
                    <li><a href="#theme-12">12. Framing of the Constitution</a></li>
                </ul>
            </nav>

            @include('public.practice.history-part-3-chapters')

            <section id="timed-set" class="scroll-mt-24">
                <h2>Timed Part III practice set · 25 marks</h2>
                <p>Allow 45 minutes. Answer all six questions. Use your last five minutes to check that you have explained the evidence for each claim.</p>
                <ol>
                    <li><p>Explain three ways a fixed land-revenue demand could still put pressure on Bengal zamindars under the Permanent Settlement. <strong>(3)</strong></p></li>
                    <li><p>Explain three reasons the rebels who reached Delhi in May 1857 gained from appealing to Bahadur Shah Zafar. <strong>(3)</strong></p></li>
                    <li><p>Compare Non-Cooperation and Civil Disobedience in three respects. Consider the action Gandhi asked people to take, one example from each campaign and how each first phase ended. <strong>(3)</strong></p></li>
                    <li>
                        <p><strong>Original practice passage.</strong> One observer describes a hand-written message carried from a town to a village to rally support in 1857. A report written after the revolt lists people suspected of carrying messages but records little about the villagers’ reasons for acting.</p>
                        <p>Identify the means of communication in the first account (1). Explain one reason a historian would approach the official list with care (1). Explain how the two accounts could be used together and identify one gap that would remain (2). <strong>(4)</strong></p>
                    </li>
                    <li>
                        <p><strong>Original practice passage.</strong> In a debate over constitutional design, one speaker argues that provinces need room to respond to local problems. Another argues that the upheaval of Partition makes strong national coordination essential.</p>
                        <p>Identify the constitutional issue (1). Explain the second speaker’s concern (1). Give one reason why dividing powers and giving the Union some stronger powers can coexist (2). <strong>(4)</strong></p>
                    </li>
                    <li><p>Explain how looking at the experience of ordinary people changes what historians can say about colonial rule and resistance. Compare one case from Colonialism and the Countryside with one from the Gandhian national movement. <strong>(8)</strong></p></li>
                </ol>
                <div class="mt-4 print:hidden"><a class="text-link" href="#timed-answers">Check the timed set answers <x-icon name="arrow"/></a></div>
            </section>

            <section id="timed-answers" class="scroll-mt-24">
                <h2>Timed set answers and marking points</h2>
                <ol>
                    <li><p><strong>Permanent Settlement (3).</strong> Revenue fell due at a fixed rate even after a poor harvest (1). Rents paid by cultivators could be hard to collect, so the zamindar might not have cash by the due date (1). Arrears could lead to the auction of the estate (1).</p></li>
                    <li><p><strong>Delhi and Zafar (3).</strong> The Mughal title lent political legitimacy (1). A recognised figure could rally people with different local leaders (1). Delhi offered a symbolic centre from which resistance could claim wider authority (1).</p></li>
                    <li><p><strong>Two movements (3).</strong> Non-Cooperation asked people to withdraw support from colonial institutions, while Civil Disobedience asked them to break specified colonial laws peacefully (1). Boycotting government schools and making salt in defiance of the salt law illustrate the difference (1). Gandhi withdrew Non-Cooperation after Chauri Chaura in 1922 and suspended the first phase of Civil Disobedience under the Gandhi–Irwin Pact in 1931 (1).</p></li>
                    <li><p><strong>Communication (4).</strong> A messenger brought a hand-written message (1). Officials recorded suspects for their own purposes and suspicion is different from evidence of participation (1). Compare names, times or places across the records (1). Villagers’ reasons or the actual response could remain unclear (1).</p></li>
                    <li><p><strong>Federal design (4).</strong> The issue is the distribution of power between the Union and the states (1). The second speaker fears that disorder after Partition requires coordination beyond a single province (1). Local matters can be handled by state institutions (1), while national matters or emergencies can justify giving the Union stronger powers in defined areas (1).</p></li>
                    <li><p><strong>People and sources (8).</strong> Official accounts often record revenue, laws and the actions of officials. In the Deccan, debtors’ attacks on documents reveal how loan records and changing credit affected rural households. In the Salt March campaign, reports of local salt-making show how people adapted a national call to local conditions. The two cases bring debt, household costs and local choices into view. Compare official records with other evidence, such as testimony or local newspapers, while asking whose perspectives survive.</p><p>Award up to 2 marks for explaining the value and limits of official accounts, 2 for each developed case, and up to 2 for comparing the two cases with a specific source or limitation.</p></li>
                </ol>
            </section>

            <section id="revision-checklist">
                <h2>Part III revision checklist</h2>
                <ul>
                    <li><strong>Theme 9.</strong> Explain who paid revenue under each system you studied. Use one agrarian example and one limitation of an official record.</li>
                    <li><strong>Theme 10.</strong> Connect causes, regional leadership, and representations of 1857. Compare how two sources frame the same event.</li>
                    <li><strong>Theme 11.</strong> Put four key events in order, then explain how a campaign drew in people with different reasons for joining.</li>
                    <li><strong>Theme 12.</strong> Explain the Assembly’s role and one debate over representation, language or the division of powers.</li>
                    <li><strong>Map practice.</strong> Use the current CBSE map list. Try locating the prescribed movements and centres on a blank outline map, then check each location.</li>
                </ul>
                <p class="source">Original practice material for the four Part III syllabus themes. <a href="https://cbseacademic.nic.in/web_material/CurriculumMain27/SecPart2/History_SecP2_2026-27.pdf">CBSE Class 12 History syllabus and map list</a>.</p>
            </section>
        </div>
    </article>
@endsection
