@section('outline')
    <ol>
        <li><a href="#section-1">Position, velocity and acceleration</a></li>
        <li><a href="#section-2">Constant acceleration and relative motion</a></li>
        <li><a href="#section-3">Projectiles and circular paths</a></li>
        <li><a href="#section-4">From trajectories to motion of charge</a></li>
        <li><a href="#section-5">Practice and model answers</a></li>
    </ol>
@endsection
<details class="chapter-jump">
    <summary>In this chapter</summary>
    @yield('outline')
</details>

<p class="takeaway mb-6">Class XI Physics foundation · Motion in a straight line and a plane. The final worked example connects the method to Class XII electrostatics.</p>

@verbatim
<section id="section-1">
    <h2>Position, velocity and acceleration</h2>
    <p>Choose an origin and a positive direction before writing any equation. The displacement Δx is x₂ − x₁, whereas distance measures the length of the path. Average speed is total distance divided by elapsed time. Average velocity is displacement divided by elapsed time. For a walk 50 m east followed by 30 m west in 20 s, the average speed is 4 m/s and average velocity is 1 m/s east.</p><p>Instantaneous velocity is the slope of the position–time graph. The slope of the velocity–time graph gives acceleration, and its signed area gives displacement. A negative velocity and positive acceleration mean the body is moving in the negative direction and slowing down at that instant.</p>
</section>

<section id="section-2">
    <h2>Constant acceleration and relative motion</h2>
    <p>For constant acceleration a, use v = u + at, s = ut + ½at² and v² = u² + 2as. A tram at 4 m/s accelerates at 1.5 m/s² for 6 s. It reaches 13 m/s and travels 51 m, which is also the area of a trapezium of width 6 s and average height 8.5 m/s.</p><p>Vector addition works component by component. Resolve a vector A directed θ above +x into A cos θ and A sin θ. Relative velocity v<sub>A/B</sub> = v<sub>A</sub> − v<sub>B</sub>. If buses move at 18 m/s east and 12 m/s west, the first moves at 30 m/s east relative to the second.</p>
</section>

<section id="section-3">
    <h2>Projectiles and circular paths</h2>
    <p>For a launch at speed u and angle θ above horizontal, x = u cos θ · t and y = u sin θ · t − ½gt² when the origin is at launch and drag is negligible. At the highest point the vertical velocity vanishes while the horizontal velocity remains u cos θ. For landing at launch height, time of flight is 2u sin θ/g and the range is u² sin(2θ)/g.</p><p>A ball launched at 20 m/s and 30°, with g = 10 m/s², has initial components 10√3 and 10 m/s. It reaches 5 m above launch, returns in 2 s and travels 20√3 m. In uniform circular motion, speed is constant but direction changes. The acceleration is v²/r = ω²r towards the centre, with angular speed ω = 2π/T.</p>
</section>

<section id="section-4">
    <h2>From trajectories to motion of charge</h2>
    <p>A camera records two objects at equal time intervals. Uniform separation of successive points implies constant speed along a straight track. Growing separation implies increasing speed. For motion in a plane, apply the equations to each component so a constant horizontal velocity can coexist with downward acceleration.</p><p><strong>Class XII connection.</strong> A charge entering a uniform electric field sideways gives a similar component problem when gravity is ignored. If a positive charge of 2 μC with mass 4 g enters a field of 1,000 N/C pointing upward, its vertical acceleration is qE/m = 0.5 m/s². After 2 s its vertical displacement is 1 m if the field region extends over its path. The initial horizontal velocity does not enter this calculation.</p><p><strong>Check.</strong> Reverse the charge sign and the vertical displacement changes sign. The horizontal component is unaffected in this ideal model.</p>
</section>

<section id="section-5">
    <h2>Practice and model answers</h2>
    <ol><li>A cart changes from −2 m/s to +4 m/s in 3 s at constant acceleration. Find acceleration and displacement.</li><li>A ball leaves a 20 m high ledge horizontally at 6 m/s. Find the time and horizontal range for g = 10 m/s².</li><li>A bead moves at 3 m/s in a circle of radius 0.5 m. Find the acceleration.</li></ol><p><strong>Answers.</strong> (1) a = 2 m/s² and s = (−2 + 4) × 3/2 = 3 m. (2) The vertical equation is 20 = 5t², so t = 2 s and the range is 12 m. (3) The acceleration is 18 m/s² towards the centre.</p>
    <p class="source">Further reading · <a href="https://cbseacademic.nic.in/web_material/CurriculumMain27/SecPart2/Physics_SecP2_2026-27.pdf">CBSE Physics curriculum, 2026–27</a></p>
</section>

@endverbatim
