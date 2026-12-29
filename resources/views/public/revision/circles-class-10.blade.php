@section('outline')
    <ol>
        <li><a href="#section-1">Tangents and secants</a></li>
        <li><a href="#section-2">Why the radius is perpendicular</a></li>
        <li><a href="#section-3">Tangents from one exterior point</a></li>
        <li><a href="#section-4">Practice and model answers</a></li>
    </ol>
@endsection
<details class="chapter-jump">
    <summary>In this chapter</summary>
    @yield('outline')
</details>

@verbatim
<section id="section-1">
    <h2>Tangents and secants</h2>
    <p>A secant meets a circle at two points. A tangent meets it at one point, the point of contact. A point inside a circle has no tangent through it. A point on the circle has one tangent through it, and an exterior point has two.</p><p>If O is the centre and T is the contact point, the tangent is perpendicular to OT. This theorem turns a tangent problem into a right-triangle problem.</p>
</section>

<section id="section-2">
    <h2>Why the radius is perpendicular</h2>
    <p>Let line l touch the circle at T and take another point Q on l. Q lies outside the circle, so OQ &gt; OT. Thus T is the point of l closest to O. The shortest segment from a point to a line is perpendicular to the line, so OT ⟂ l. You can justify the shortest-segment fact using Pythagoras: every segment to a different point on the line is the hypotenuse of a right triangle with the perpendicular as a leg.</p><p><strong>Worked example.</strong> A tangent from P touches a circle of radius 7 cm at T. If OP = 25 cm, then PT = √(25² − 7²) = 24 cm. The right angle is at T, making OP the hypotenuse.</p>
</section>

<section id="section-3">
    <h2>Tangents from one exterior point</h2>
    <p>From exterior point P draw tangents PA and PB to a circle centred at O. Triangles OAP and OBP are right-angled at A and B. They share hypotenuse OP, and OA = OB as radii. They are congruent by RHS, so PA = PB. This also gives ∠APO = ∠OPB.</p><p>Angles OAP and OBP are 90°. In quadrilateral OAPB, the remaining two angles sum to 180°, so ∠APB = 180° − ∠AOB. If the central angle is 122°, the angle between the tangents is 58°.</p><p><strong>Tangential quadrilateral.</strong> If a circle touches all four sides of ABCD, the two tangent lengths from each vertex equal one another. Grouping the four sides by these equal pieces gives AB + CD = BC + AD.</p>
</section>

<section id="section-4">
    <h2>Practice and model answers</h2>
    <ol><li>A circle has radius 5 cm. An external point is 13 cm from its centre. Find either tangent length.</li><li>Two tangents make an angle of 64°. Find the smaller angle between the radii to the contacts.</li><li>A quadrilateral circumscribed around a circle has AB = 8 cm, BC = 7 cm and CD = 6 cm. Find AD.</li></ol><p><strong>Answers.</strong> (1) √(13² − 5²) = 12 cm. (2) 180° − 64° = 116°. (3) AB + CD = BC + AD, so AD = 8 + 6 − 7 = 7 cm.</p><p class="source">Further reading: <a href="https://www.ncert.nic.in/textbook/pdf/jemh1ps.pdf">NCERT Class 10 Mathematics contents</a> · <a href="https://cbseacademic.nic.in/web_material/CurriculumMain27/SecPart1/Maths_SecP1X_2026-27.pdf">CBSE Class 10 Mathematics curriculum, 2026–27</a></p>
</section>

@endverbatim
