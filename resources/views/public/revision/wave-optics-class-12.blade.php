@section('outline')
    <ol>
        <li><a href="#section-1">Wavefronts and Huygens’ principle</a></li>
        <li><a href="#section-2">Reflection and refraction from wavefronts</a></li>
        <li><a href="#section-3">Interference and coherent sources</a></li>
        <li><a href="#section-4">Young’s double-slit experiment</a></li>
        <li><a href="#section-5">Single-slit diffraction</a></li>
        <li><a href="#section-6">Practice and model answers</a></li>
    </ol>
@endsection
<details class="chapter-jump">
    <summary>In this chapter</summary>
    @yield('outline')
</details>

<p class="takeaway mb-6">Class XII Physics · CBSE Unit VI. Notes, worked examples and practice answers for the 2026–27 theory syllabus.</p>

@verbatim
<section id="section-1">
    <h2>Wavefronts and Huygens’ principle</h2>
    <p>A wavefront joins points at the same phase of a wave at an instant. A crest across a water surface gives a simple analogy. A light ray indicates the direction of propagation and is perpendicular to its wavefront in a uniform, isotropic medium. A small patch of a spherical wavefront very far from its source is approximately plane.</p>
    <table><thead><tr><th scope="col">Source or setting</th><th scope="col">Wavefront shape</th><th scope="col">Ray direction</th></tr></thead><tbody>
    <tr><td>Point source in a uniform medium</td><td>Concentric spheres</td><td>Radially outward</td></tr>
    <tr><td>Long, straight line source</td><td>Approximately cylindrical away from the ends</td><td>Outward and perpendicular to the axis</td></tr>
    <tr><td>Collimated beam</td><td>Plane</td><td>Parallel normals</td></tr>
    </tbody></table>
    <p>Huygens’ principle treats every point on a wavefront as a source of secondary wavelets. After time Δt each wavelet has radius vΔt in a uniform medium of wave speed v. The forward common tangent, called the envelope, locates the next wavefront. Construct the wavefront first, then draw its normal to find the ray direction.</p>
</section>

<section id="section-2">
    <h2>Reflection and refraction from wavefronts</h2>
    <p><strong>Reflection.</strong> Let a plane wavefront AB reach a plane mirror at A first. After time Δt the incident ray through B reaches C on the mirror, so BC = vΔt. In the same interval the secondary reflected wavelet about A also has radius AD = vΔt. Draw the tangent from C touching that wavelet at D. CD is the new reflected wavefront, so AD is perpendicular to CD. The right triangles ABC and CDA share hypotenuse AC, and BC = AD. Thus the angle of AB to the reflecting surface equals the angle of CD to the surface. Taking normals turns these into the angles of incidence and reflection, giving i = r.</p>
    <p><strong>Refraction.</strong> Repeat the construction at an interface, with A reaching the second medium first. BC = v<sub>1</sub>Δt remains the distance the incident wave travels in medium 1. AD = v<sub>2</sub>Δt is the radius of the wavelet in medium 2. The right triangles now give sin i = BC/AC and sin r = AD/AC. Therefore sin i/sin r = v<sub>1</sub>/v<sub>2</sub> = n<sub>2</sub>/n<sub>1</sub>, because n = c/v. This gives Snell’s law, n<sub>1</sub> sin i = n<sub>2</sub> sin r.</p>
    <p>When medium 2 is slower, the wavelet radius AD is smaller and the refracted ray bends toward the normal. The frequency remains fixed across the boundary, so the shorter speed means a shorter wavelength.</p>
</section>

<section id="section-3">
    <h2>Interference and coherent sources</h2>
    <p>At a point where two light waves overlap, add their electric fields. The intensity depends on the time average of the square of the resultant field. If the waves have the same frequency and a stable phase difference, fixed bright and dark regions can persist. Sources with that property are coherent. Two independent ordinary lamps typically give rapidly changing relative phase. In a double-slit arrangement the two slits are illuminated by the same source, so they can act as coherent secondary sources.</p>
    <p>For waves emitted in phase, a path difference of mλ gives constructive interference. A path difference of (m + ½)λ gives destructive interference, where m is an integer and λ is the wavelength. When the waves have equal amplitudes, constructive superposition doubles the amplitude and gives four times the intensity of one wave. Destructive superposition gives zero intensity in that equal-amplitude case. Unequal amplitudes give minima that retain some intensity.</p>
</section>

<section id="section-4">
    <h2>Young’s double-slit experiment</h2>
    <p>Two narrow slits separated by d illuminate a screen at distance D. Near the centre of the pattern, with D much larger than d, successive bright fringes are separated by β = λD/d. The same spacing applies between successive dark fringes. Here β denotes fringe width, which is the spacing between fringe centres. A point on the perpendicular bisector receives equal path lengths, so it is bright if the slits emit in phase.</p>
    <p><strong>Worked example.</strong> A light source of wavelength 600 nm illuminates two slits 0.30 mm apart, with the screen 1.5 m away. Use consistent units. β = (600 × 10<sup>−9</sup> m)(1.5 m)/(0.30 × 10<sup>−3</sup> m) = 3.0 × 10<sup>−3</sup> m = 3.0 mm. The first dark fringe sits halfway between the central bright fringe and the next bright fringe, 1.5 mm from the centre.</p>
    <p>Holding the geometry fixed, a longer wavelength gives wider spacing. Moving the screen farther away also increases the spacing. Increasing slit separation reduces it. CBSE prescribes the final fringe-width expression for this experiment.</p>
</section>

<section id="section-5">
    <h2>Single-slit diffraction</h2>
    <p>Diffraction is the spreading of a wave when it passes through an opening or around an obstacle. It is easier to see when the opening width is comparable to the wavelength. In single-slit diffraction, different parts of the same opening send wavelets to the screen. At the centre they arrive in phase. Away from the centre they can partly or fully cancel. The result is a wide, bright central maximum flanked by much weaker maxima.</p>
    <p>The width of the central maximum is measured between its first dark minima. Narrowing the slit makes the central maximum wider. Increasing wavelength also makes it wider. Compare this with the approximately evenly spaced bright bands in Young’s experiment. The CBSE theory scope treats central-maximum width qualitatively.</p>
</section>

<section id="section-6">
    <h2>Practice and model answers</h2>
    <ol>
    <li><strong>Why is a wavefront perpendicular to a ray?</strong> In a uniform, isotropic medium the local direction of advance is normal to the surface of equal phase. That direction defines the ray.</li>
    <li><strong>What happens to fringe width if d is doubled and D is halved?</strong> β is proportional to D/d, so it becomes one-quarter of its original value at fixed λ.</li>
    <li><strong>Why can two coherent waves fail to give completely dark minima?</strong> Their amplitudes may differ. Opposite phases reduce the resultant amplitude to the magnitude of the difference.</li>
    <li><strong>What happens when the width of a single slit is reduced?</strong> Diffraction spreads light through larger angles and increases the width between the first minima.</li>
    </ol>
    <p>See the <a href="https://cbseacademic.nic.in/web_material/CurriculumMain27/SecPart2/Physics_SecP2_2026-27.pdf">CBSE Class XII Physics theory syllabus for 2026–27</a>.</p>
</section>

@endverbatim
