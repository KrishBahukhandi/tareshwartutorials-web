@section('outline')
    <ol>
        <li><a href="#section-1">Turn the description into a right triangle</a></li>
        <li><a href="#section-2">One observation</a></li>
        <li><a href="#section-3">Two observations from the same side</a></li>
        <li><a href="#section-4">Practice and model answers</a></li>
    </ol>
@endsection
<details class="chapter-jump">
    <summary>In this chapter</summary>
    @yield('outline')
</details>

@verbatim
<section id="section-1">
    <h2>Turn the description into a right triangle</h2>
    <p>Draw a horizontal reference line from the observer and a sight line to the target. The angle of elevation is measured upward from the horizontal. The angle of depression is measured downward from the horizontal. On level ground, the depression angle from a raised point equals the elevation angle from the lower point because the two horizontal reference lines are parallel.</p><p>Usually the unknown elevation is a vertical leg, and the ground distance is the adjacent leg. That makes tan θ = vertical difference / horizontal distance the natural starting point. Use sin or cos if the sloping line of sight is given.</p>
</section>

<section id="section-2">
    <h2>One observation</h2>
    <p>A surveyor stands 24 m from the base of a tower. From a point 1.5 m above the ground, the angle of elevation to the top is 45°. The height above the surveyor’s eyes is 24 tan 45° = 24 m. The full tower height is 25.5 m.</p><p>From a cliff 18 m above a boat’s water level, the angle of depression to the boat is 30°. Let d be the horizontal distance. Then 18/d = tan 30° = 1/√3. Hence d = 18√3 m. The slant distance would be 18/sin 30° = 36 m.</p>
</section>

<section id="section-3">
    <h2>Two observations from the same side</h2>
    <p>A person on level ground moves 20 m straight toward a tower. The angle of elevation changes from 30° to 60°. Let x be the nearer horizontal distance, so the farther distance is x + 20. If viewing height is negligible, the tower height h satisfies h = √3x and h = (x + 20)/√3. Thus 3x = x + 20, so x = 10 m and h = 10√3 m.</p><p class="takeaway"><strong>Draw the positions first.</strong> For two points on the same side, their separation is a difference of distances from the foot. If the foot lies between the points, their separation is the sum.</p>
</section>

<section id="section-4">
    <h2>Practice and model answers</h2>
    <ol><li>A pole has a 9 m shadow when the sun’s elevation is 60°. Find its height.</li><li>A lookout 32 m above a level field sees a marker at a depression of 45°. Find the horizontal distance and slant distance.</li><li>Two observers stand on opposite sides of a tower, 36 m apart. Their elevation angles are 30° and 60°. Find the tower’s height, neglecting eye height.</li></ol><p><strong>Answers.</strong> (1) 9 tan 60° = 9√3 m. (2) Horizontal distance 32 m, slant distance 32√2 m by Pythagoras. (3) If the height is h, the distances from the foot are h√3 and h/√3. Their sum is 36, giving 4h/√3 = 36 and h = 9√3 m.</p><p class="source">Further reading: <a href="https://www.ncert.nic.in/textbook/pdf/jemh1ps.pdf">NCERT Class 10 Mathematics contents</a> · <a href="https://cbseacademic.nic.in/web_material/CurriculumMain27/SecPart1/Maths_SecP1X_2026-27.pdf">CBSE Class 10 Mathematics curriculum, 2026–27</a></p>
</section>

@endverbatim
