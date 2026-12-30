@section('outline')
    <ol>
        <li><a href="#section-1">Reflection and spherical mirrors</a></li>
        <li><a href="#section-2">Refraction, total internal reflection and fibres</a></li>
        <li><a href="#section-3">Spherical refraction and thin lenses</a></li>
        <li><a href="#section-4">Lens power, contact combinations and prisms</a></li>
        <li><a href="#section-5">Microscopes and astronomical telescopes</a></li>
        <li><a href="#section-6">Practice and model answers</a></li>
    </ol>
@endsection
<details class="chapter-jump">
    <summary>In this chapter</summary>
    @yield('outline')
</details>

<p class="takeaway mb-6">Class XII Physics · CBSE Unit VI, Chapter 9. Notes, worked examples and practice answers for the 2026–27 theory syllabus.</p>

@verbatim
<section id="section-1">
    <h2>Reflection and spherical mirrors</h2>
    <p>Ray optics models the path of light by rays. At reflection, the incident ray, reflected ray and normal are coplanar, and i = r when angles are measured from the normal. At the pole of a spherical mirror, the normal is the principal axis. A paraxial ray parallel to the axis reflects through the focus of a concave mirror, or appears to come from the virtual focus of a convex mirror. A ray through the centre of curvature returns along its original path.</p>
    <p>With an incident ray travelling left to right, take rightward axial distances as positive and measure from the pole. Upward heights are positive. For a real object on the left, u &lt; 0. A concave mirror has f &lt; 0 and a convex mirror has f &gt; 0. The paraxial relations are 1/f = 1/v + 1/u, f = R/2 and transverse magnification m = −v/u. A negative magnification means an inverted image.</p>
    <p><strong>Worked example.</strong> A concave mirror with f = −12 cm sees an object at u = −18 cm. Then 1/v = −1/12 + 1/18 = −1/36, so v = −36 cm. The image is real, inverted and twice as tall as the object because m = −2. If the object moves inside the focus, the reflected rays diverge and their backward extensions give an upright virtual image.</p>
</section>

<section id="section-2">
    <h2>Refraction, total internal reflection and fibres</h2>
    <p>For refraction, n = c/v describes the refractive index of a medium and n<sub>1</sub> sin i = n<sub>2</sub> sin r gives Snell’s law. Going from lower index to higher index makes an oblique ray bend towards the normal. Frequency stays fixed through the interface, while speed and wavelength change. At normal incidence there is no bending.</p>
    <p>For incidence from a higher index n<sub>1</sub> to a lower index n<sub>2</sub>, there is a critical angle with sin i<sub>c</sub> = n<sub>2</sub>/n<sub>1</sub>. At i<sub>c</sub> the refracted direction lies along the boundary. For i &gt; i<sub>c</sub>, total internal reflection keeps the ray in the higher-index medium. Both the direction of incidence and the critical-angle condition matter.</p>
    <p>An optical fibre uses a high-index core surrounded by lower-index cladding. Light entering within an appropriate range of angles is guided along the core by repeated total internal reflection. The cladding supplies the lower index around the core, allowing a signal to travel along the fibre even where the fibre gently curves.</p>
    <p><strong>Worked example.</strong> At a glass–air boundary with indices 1.50 and 1.00, sin i<sub>c</sub> = 1/1.50, so i<sub>c</sub> ≈ 41.8°. A ray inside the glass striking the boundary at 50° to the normal undergoes total internal reflection.</p>
</section>

<section id="section-3">
    <h2>Spherical refraction and thin lenses</h2>
    <p>At one spherical surface separating index n<sub>1</sub> from index n<sub>2</sub>, the paraxial refraction formula is n<sub>2</sub>/v − n<sub>1</sub>/u = (n<sub>2</sub> − n<sub>1</sub>)/R. Distances are measured from the surface vertex, with R positive when the centre of curvature is to its right. A convex glass surface with its centre on the right has R &gt; 0 for light arriving from the left in air.</p>
    <p>A thin lens combines two refracting surfaces. The image from the first surface supplies the object distance for the second. For negligible thickness and identical surroundings on both sides, adding the two surface equations cancels the intermediate-image terms. The result is 1/v − 1/u = 1/f, with lens maker’s formula 1/f = (n<sub>lens</sub>/n<sub>medium</sub> − 1)(1/R<sub>1</sub> − 1/R<sub>2</sub>). These formulas use paraxial rays and signed radii.</p>
    <p>For a convex converging lens in air, a ray parallel to the axis goes through the far focus. A ray close to the axis through the optical centre continues essentially undeviated. A diverging lens sends a parallel incident ray out as if it had come from the near focus. Use these rays or their backward extensions to locate real or virtual images. The transverse magnification is m = v/u.</p>
    <p><strong>Worked example.</strong> For f = +10 cm and u = −15 cm, 1/v = 1/10 − 1/15 = 1/30, so the image is 30 cm to the right of the lens. The magnification is −2, giving a real, inverted image twice the object height.</p>
</section>

<section id="section-4">
    <h2>Lens power, contact combinations and prisms</h2>
    <p>Power is P = 1/f when f is in metres. Its unit is the dioptre (D). A converging lens has positive power and a diverging lens has negative power. For thin lenses in contact in the same medium, powers add because the intermediate-image term cancels between the two thin-lens equations. For example, +5.0 D combined with −2.0 D gives +3.0 D and f ≈ +0.333 m.</p>
    <p>For a prism of angle A, the internal refraction angles relative to the two surface normals satisfy r<sub>1</sub> + r<sub>2</sub> = A. The total deviation is δ = (i − r<sub>1</sub>) + (e − r<sub>2</sub>) = i + e − A. At minimum deviation the path is symmetric, so i = e and r<sub>1</sub> = r<sub>2</sub> = A/2. The prism index relative to the surrounding medium is sin[(A + δ<sub>min</sub>)/2]/sin(A/2).</p>
    <p><strong>Worked example.</strong> With A = 60° and δ<sub>min</sub> = 40°, the relative index is sin 50°/sin 30° ≈ 1.53. The incidence and emergence angles at minimum deviation are both 50°.</p>
</section>

<section id="section-5">
    <h2>Microscopes and astronomical telescopes</h2>
    <p>Magnifying power compares angles at the eye. Let D represent the near-point distance, conventionally 25 cm. A simple microscope uses a converging lens with the object inside its focal length for a near-point image, or at its focal plane for a relaxed eye.</p>
    <table><thead><tr><th>Instrument</th><th>Image formation and magnifying power</th></tr></thead><tbody>
    <tr><td>Simple microscope</td><td>One lens forms a magnified virtual view. Angular magnification is D/f for a final image at infinity and 1 + D/f for a final image at the near point.</td></tr>
    <tr><td>Compound microscope</td><td>The objective makes a real, enlarged intermediate image. The eyepiece magnifies it. Magnitude is |v<sub>o</sub>/u<sub>o</sub>| × D/f<sub>e</sub> for infinity, or |v<sub>o</sub>/u<sub>o</sub>| × (1 + D/f<sub>e</sub>) for the near point.</td></tr>
    <tr><td>Astronomical telescope</td><td>A long-focus objective collects light from a distant object and forms a real image. With a short-focus eyepiece, normal adjustment gives angular magnification magnitude f<sub>o</sub>/f<sub>e</sub>. For the final image at D, the magnitude is (f<sub>o</sub>/f<sub>e</sub>)(1 + f<sub>e</sub>/D).</td></tr>
    </tbody></table>
    <p>A refracting telescope uses an objective lens. A reflecting telescope uses a concave primary mirror, which allows a large aperture and avoids dispersion in the primary image formation. An eyepiece magnifies the image in either design. For a simple refractor in normal adjustment, separation is f<sub>o</sub> + f<sub>e</sub>. With focal lengths 100 cm and 5.0 cm, this gives separation 105 cm and an inverted view with angular magnification magnitude 20.</p>
</section>

<section id="section-6">
    <h2>Practice and model answers</h2>
    <ol><li>A convex mirror has f = +20 cm and u = −20 cm. Find v and identify the image.</li><li>Why is total internal reflection impossible for a ray travelling from air into glass?</li><li>Find the focal length of a contact pair with powers +4.0 D and −6.0 D.</li><li>A prism with A = 60° has equal entrance and exit angles of 48°. Find its deviation.</li><li>Find the normal-adjustment angular magnification magnitude for a telescope with f<sub>o</sub> = 80 cm and f<sub>e</sub> = 4.0 cm. Which instrument element differs between refracting and reflecting designs?</li></ol>
    <p><strong>Answers.</strong> (1) 1/v = 1/20 + 1/20, so v = +10 cm and m = +0.50. The image is virtual, upright and diminished. (2) The ray starts in the lower-index medium. Total internal reflection requires incidence from the higher-index side. (3) P = −2.0 D, so f = −0.50 m. (4) δ = 48° + 48° − 60° = 36°. (5) |M| = 80/4.0 = 20. The objective is a lens in the refractor and a concave mirror in the reflector.</p>
    <p class="source">Further reading · <a href="https://cbseacademic.nic.in/web_material/CurriculumMain27/SecPart2/Physics_SecP2_2026-27.pdf#page=15">CBSE Physics curriculum, 2026–27</a></p>
</section>

@endverbatim
