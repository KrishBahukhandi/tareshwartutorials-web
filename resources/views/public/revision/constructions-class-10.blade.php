@section('outline')
    <ol>
        <li><a href="#section-1">Where this chapter fits</a></li>
        <li><a href="#section-2">Divide a segment in a given ratio</a></li>
        <li><a href="#section-3">Construct a similar triangle to scale</a></li>
        <li><a href="#section-4">Draw both tangents from an exterior point</a></li>
        <li><a href="#section-5">Practice and model answers</a></li>
    </ol>
@endsection
<details class="chapter-jump">
    <summary>In this chapter</summary>
    @yield('outline')
</details>

<p class="takeaway">Older NCERT edition · Constructions. Check your school’s prescribed edition for exam coverage.</p>

@verbatim
<section id="section-1">
    <h2>Where this chapter fits</h2>
    <p>Constructions is Chapter 11 in older NCERT editions. The 2026–27 CBSE Class 10 mathematics syllabus lists triangle similarity and circle tangents without a separate Constructions unit. Use these notes with your school’s prescribed edition or for practical geometry revision.</p><p>A classical construction uses a straightedge for lines and a compass for circles and transferring lengths. Keep construction arcs visible and write a short proof to show why the result has the requested property.</p>
</section>

<section id="section-2">
    <h2>Divide a segment in a given ratio</h2>
    <p>To divide AB internally in ratio m:n, draw a ray from A at an acute angle to AB. On it, mark m + n equal compass steps A₁, A₂, …, Aₘ₊ₙ. Join Aₘ₊ₙ to B. Through Aₘ draw a line parallel to Aₘ₊ₙB and let it meet AB at P. Then AP:PB = m:n.</p><p>The parallel line gives similar triangles, so AP/AB = AAₘ/AAₘ₊ₙ = m/(m + n). Subtracting AP from AB yields the requested ratio. For ratio 3:2 using five marks, draw the parallel through A₃.</p>
</section>

<section id="section-3">
    <h2>Construct a similar triangle to scale</h2>
    <p>Suppose △ABC is given and the desired scale from it is m/n. Draw a ray from A away from the interior of the triangle. Mark max(m, n) equal steps from A on the ray. Join its nth mark to B. Through the mth mark draw a parallel to that join, meeting the line AB at B′. Through B′ draw a parallel to BC, meeting AC or its extension at C′. Then △AB′C′ ∼ △ABC, with AB′/AB = m/n.</p><p>For scale 5/3, use the third mark to draw the reference join and the fifth to locate the parallel. B′ lies beyond B. For scale 2/5, use the fifth mark for the reference join and the second for the parallel. B′ lies between A and B.</p>
</section>

<section id="section-4">
    <h2>Draw both tangents from an exterior point</h2>
    <p>Join external point P to centre O. Construct midpoint M of OP with its perpendicular bisector. Draw the auxiliary circle centred at M with radius MO. It intersects the given circle at T₁ and T₂. Join P to both intersections.</p><p>Since OP is a diameter of the auxiliary circle, ∠OT₁P and ∠OT₂P are right angles. Each segment from P is perpendicular to the radius at its contact point, so each is a tangent to the original circle.</p>
</section>

<section id="section-5">
    <h2>Practice and model answers</h2>
    <ol><li>Which ray mark determines the parallel for dividing AB in ratio 4:3?</li><li>For an enlargement of scale 7/4, which marks determine the reference join and the parallel?</li><li>In the tangent construction with OP = 10 cm, what is the radius of the auxiliary circle?</li></ol><p><strong>Answers.</strong> (1) Mark seven equal steps. Join the seventh mark to B and draw the parallel through the fourth. (2) Join mark four to B and draw the parallel through mark seven. (3) It is half the length of OP, so the radius is 5 cm.</p><p class="source"><a href="https://ncert.nic.in/pdf/publication/exemplarproblem/classX/mathematics/jeep214.pdf#page=3">NCERT Exemplar, older chapter sequence</a></p><p class="source">Further reading: <a href="https://www.ncert.nic.in/textbook/pdf/jemh1ps.pdf">NCERT Class 10 Mathematics contents</a> · <a href="https://cbseacademic.nic.in/web_material/CurriculumMain27/SecPart1/Maths_SecP1X_2026-27.pdf">CBSE Class 10 Mathematics curriculum, 2026–27</a></p>
</section>

@endverbatim
