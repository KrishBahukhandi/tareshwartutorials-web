@section('outline')
    <ol>
        <li><a href="#section-1">Reflection and refraction</a></li>
        <li><a href="#section-2">Images and optical instruments</a></li>
        <li><a href="#section-3">Wavefronts, interference and diffraction</a></li>
        <li><a href="#section-4">Extended problems in ray and wave optics</a></li>
        <li><a href="#section-5">Practice and model answers</a></li>
    </ol>
@endsection
<details class="chapter-jump">
    <summary>In this chapter</summary>
    @yield('outline')
</details>

<p class="takeaway mb-6">Class XII Physics · Unit VI, Optics. Ray methods and the wave model are both part of the prescribed unit.</p>

@verbatim
<section id="section-1">
    <h2>Reflection and refraction</h2>
    <p>Ray optics treats light as travelling along rays. The incident and reflected rays make equal angles with the surface normal. At a boundary, n₁ sin i = n₂ sin r, with all angles measured from the normal. Light bends towards the normal on entering a medium with larger refractive index. Frequency stays fixed at the boundary while speed and wavelength change.</p><p>Total internal reflection requires travel from higher to lower refractive index and an incidence angle greater than the critical angle. For glass of index 1.5 meeting air, sin i<sub>c</sub> = 1/1.5 and i<sub>c</sub> ≈ 41.8°. Optical fibres guide light using this principle.</p>
</section>

<section id="section-2">
    <h2>Images and optical instruments</h2>
    <p>For Cartesian sign conventions, measure distances from the pole or optical centre and take the direction of incident light as positive. A mirror obeys 1/f = 1/v + 1/u and has magnification −v/u. A thin lens obeys 1/f = 1/v − 1/u and has magnification v/u.</p><p><strong>Worked example.</strong> A converging lens of focal length 15 cm has an object 30 cm to its left. With f = +15 cm and u = −30 cm, 1/v = 1/15 − 1/30 = 1/30. The image 30 cm to the right is real and inverted, with magnification −1. Its power is 1/0.15 ≈ +6.67 dioptres. A microscope combines lenses to magnify a nearby object. For an astronomical telescope in normal adjustment, angular magnification magnitude is f<sub>objective</sub>/f<sub>eyepiece</sub>.</p>
</section>

<section id="section-3">
    <h2>Wavefronts, interference and diffraction</h2>
    <p>A wavefront connects points of equal phase. Huygens’s principle describes each point as a source of secondary wavelets whose envelope forms the next wavefront. Two coherent sources have a stable phase difference. In Young’s double-slit setup, for small angles, neighbouring bright fringes have spacing β = λD/d, where D is screen distance and d is slit separation. Path differences mλ give constructive interference for sources in phase.</p><p>Light also spreads through a single narrow opening. The central bright region grows wider as the slit narrows. This diffraction pattern arises because contributions from different parts of the slit interfere.</p>
</section>

<section id="section-4">
    <h2>Extended problems in ray and wave optics</h2>
    <p><strong>Ray tracing.</strong> A convex lens has focal length +20 cm. An object 30 cm to its left gives u = −30 cm. Using 1/v − 1/u = 1/f gives 1/v = 1/20 − 1/30 = 1/60 and v = +60 cm. The magnification v/u is −2, so the image is real, inverted and twice as high. A ray through the optical centre and a parallel ray refracted through the far focus locate the same image.</p><p><strong>Wavefront reasoning.</strong> A wavefront joins points of equal phase. Its normal identifies the propagation direction in an isotropic medium. The slower speed in a denser optical medium can turn that normal at a boundary. Total internal reflection requires travel from higher to lower refractive index and incidence greater than the critical angle.</p><p><strong>Interference and diffraction.</strong> A 600 nm wavelength in a double slit of separation 0.30 mm viewed 1.5 m away gives fringe spacing λD/d = 3 mm under the small-angle approximation. Halving d doubles that spacing. Narrowing a <em>single</em> slit instead widens the diffraction pattern; the first minimum occurs approximately at angle λ/a in radians for slit width a. Identify whether d means slit spacing or a means the width.</p>
</section>

<section id="section-5">
    <h2>Practice and model answers</h2>
    <ol><li>Light in air meets water of index 4/3 with sin i = 2/3. Find sin r.</li><li>Find the power of a diverging lens with focal length −0.25 m.</li><li>For λ = 500 nm, D = 2 m and d = 0.5 mm, find the fringe spacing.</li></ol><p><strong>Answers.</strong> (1) sin r = (2/3)/(4/3) = 1/2. (2) −4 D. (3) (500 × 10⁻⁹ × 2)/(0.5 × 10⁻³) = 0.002 m, or 2 mm.</p>
    <p class="source">Further reading · <a href="https://cbseacademic.nic.in/web_material/CurriculumMain27/SecPart2/Physics_SecP2_2026-27.pdf">CBSE Physics curriculum, 2026–27</a></p>
</section>

@endverbatim
