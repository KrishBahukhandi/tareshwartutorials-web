@section('outline')
    <ol>
        <li><a href="#section-1">How the eye focuses</a></li>
        <li><a href="#section-2">Diagnose vision defects with ray paths</a></li>
        <li><a href="#section-3">Dispersion and rainbows</a></li>
        <li><a href="#section-4">Light through the atmosphere</a></li>
        <li><a href="#section-5">Practice questions and answers</a></li>
    </ol>
@endsection
<details class="chapter-jump">
    <summary>In this chapter</summary>
    @yield('outline')
</details>

@verbatim
<section id="section-1">
    <h2>How the eye focuses</h2>
    <p>Light enters through the transparent cornea, passes through the pupil, then through the eye lens and reaches the retina. The cornea provides most refraction. The lens adjusts focus, while the <strong>iris</strong> changes pupil size to control the amount of incoming light.</p>
    <p>The retina receives a real, inverted image. Light-sensitive cells turn its pattern into nerve signals that travel along the optic nerve. Vision depends on the brain interpreting those signals.</p>
    <h3>Accommodation</h3><p>To focus a distant object, the ciliary muscles relax and the lens becomes thinner with a longer focal length. To focus a nearby object, the muscles contract and the lens becomes thicker with a shorter focal length. This adjustment is <strong>accommodation</strong>.</p>
    <p>The nearest point of clear vision for a typical young adult is about 25 cm. A normal eye can focus very distant objects with its accommodation relaxed. Both benchmarks are idealisations for school calculations.</p>
</section>

<section id="section-2">
    <h2>Diagnose vision defects with ray paths</h2>
    <table><thead><tr><th>Defect</th><th>Where rays focus and how to correct it</th></tr></thead><tbody><tr><th>Myopia</th><td>Distant rays focus in front of the retina. A concave spectacle lens diverges the rays slightly before they enter the eye.</td></tr><tr><th>Hypermetropia</th><td>Rays from a nearby object would focus behind the retina. A convex spectacle lens starts bringing the rays together before they enter.</td></tr><tr><th>Presbyopia</th><td>Age reduces accommodation, often moving the near point farther away. Reading correction, bifocals or progressive lenses can supply suitable power for different distances.</td></tr></tbody></table>
    <p>Myopia may result from an eye that is too long for its refracting power. Hypermetropia can arise when the eye is too short or has too little converging power. Cataract is clouding of the eye lens, which affects the light reaching the retina.</p>
    <p><strong>Worked example.</strong> A myopic eye can focus distant objects only up to 50 cm. The lens should make rays from infinity appear to start 50 cm in front of it. Its focal length is about −0.50 m, so its power is −2.0 D.</p>
</section>

<section id="section-3">
    <h2>Dispersion and rainbows</h2>
    <p>A prism can separate white light into colours. This is <strong>dispersion</strong>. The refractive index of glass depends on wavelength, so different colours bend by different amounts. For ordinary glass, violet bends more than red. The spectrum runs from violet through indigo, blue, green, yellow and orange to red.</p>
    <p>A second suitable prism in an inverted orientation can recombine the separated rays into white light. This supports the idea that a prism sorts the colours already present.</p>
    <p>In a primary rainbow, sunlight refracts and disperses when it enters raindrops, reflects internally and refracts again as it leaves. Different directions from many drops send different colours to the observer. The Sun is behind the observer and rain lies ahead. Red is outside and violet inside in the primary bow.</p>
</section>

<section id="section-4">
    <h2>Light through the atmosphere</h2>
    <p>Atmospheric air varies in density and refractive index with height and temperature. Its layers can bend rays continuously. A star’s apparent position and brightness fluctuate as moving air changes the path of its light. Planets look steadier because their apparent disks send many rays whose variations partly average out.</p>
    <p>Atmospheric refraction can lift the apparent image of the Sun above the horizon when the real Sun is just below. This makes sunrise visible a little earlier and sunset visible a little later.</p>
    <h3>Scattering explains sky colours</h3><p>Small air molecules scatter shorter visible wavelengths more strongly. Blue light is scattered across the sky, so it reaches the eye from many directions. At sunrise or sunset the direct rays travel farther through the atmosphere. Much short-wavelength light scatters out of the direct path, making the remaining light redder.</p>
    <p>Fine particles can reveal a beam by scattering light towards the observer, as in dusty air. This visible scattering by fine particles is often called the <strong>Tyndall effect</strong>. Scattering sends light in many directions, while dispersion in a prism sorts colours by their angles of refraction.</p>
</section>

<section id="section-5">
    <h2>Practice questions and answers</h2>
    <h3>1. Why does the pupil become smaller in strong light?</h3><p>The iris narrows the opening, reducing the light entering the eye.</p>
    <h3>2. A student reads comfortably but cannot see a distant board clearly. Which defect is likely?</h3><p>Myopia. A concave lens can help shift the focus for distant objects back towards the retina.</p>
    <h3>3. What is the power of a lens with f = +0.40 m?</h3><p>P = 1/0.40 = +2.5 D. The positive power indicates convergence.</p>
    <h3>4. Why do stars twinkle more noticeably than planets?</h3><p>A distant star appears almost pointlike. Changes in atmospheric refraction alter the light arriving from that single direction. A planet's extended image averages variation from many points.</p>
    <h3>5. Explain why direct sunlight can look orange near sunset.</h3><p>It passes through a longer stretch of atmosphere, which scatters a larger share of shorter wavelengths out of the direct beam. Longer wavelengths dominate the light that still travels straight to the eye.</p><p class="source"><strong>Further reading</strong> · <a href="https://www.ncert.nic.in/textbook/pdf/jesc110.pdf">NCERT, Science, Chapter 10</a></p>
</section>

@endverbatim
