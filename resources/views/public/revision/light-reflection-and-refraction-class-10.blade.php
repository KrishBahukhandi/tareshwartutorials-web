@section('outline')
    <ol>
        <li><a href="#section-1">Reflection and spherical mirrors</a></li>
        <li><a href="#section-2">Read mirror images and calculate position</a></li>
        <li><a href="#section-3">Refraction and refractive index</a></li>
        <li><a href="#section-4">Lenses, image formation and power</a></li>
        <li><a href="#section-5">Practice questions and answers</a></li>
    </ol>
@endsection
<details class="chapter-jump">
    <summary>In this chapter</summary>
    @yield('outline')
</details>

@verbatim
<section id="section-1">
    <h2>Reflection and spherical mirrors</h2>
    <p>Light changes direction at a reflecting surface. Draw the <strong>normal</strong> at the point of incidence. The angle of incidence equals the angle of reflection, both measured from the normal. The incident ray, reflected ray and normal lie in one plane.</p>
    <p>A <strong>concave mirror</strong> curves inward on its reflecting side and can converge parallel rays. A <strong>convex mirror</strong> curves outward and spreads reflected rays. The midpoint is the pole P. The principal axis passes through P and the centre of curvature C. The principal focus F is about halfway between P and C for a mirror of small aperture. The magnitude of the focal length is half the radius of curvature.</p>
    <h3>Draw a mirror ray diagram from the tip of the object</h3><ol><li>A ray parallel to the axis reflects through F for a concave mirror. For a convex mirror it appears to come from F behind the surface.</li><li>A ray directed through C returns along its incident path. A ray through or directed towards F reflects parallel to the axis.</li><li>Find where two reflected rays meet. Their meeting gives a real image. When only their backward extensions meet, the image is virtual.</li></ol>
</section>

<section id="section-2">
    <h2>Read mirror images and calculate position</h2>
    <table><thead><tr><th>Object for a concave mirror</th><th>Image</th></tr></thead><tbody><tr><th>Beyond C</th><td>Between F and C, real, inverted and smaller</td></tr><tr><th>At C</th><td>At C, real, inverted and same size</td></tr><tr><th>Between C and F</th><td>Beyond C, real, inverted and larger</td></tr><tr><th>At F</th><td>Reflected rays are parallel. The image is at infinity in the ideal model.</td></tr><tr><th>Between F and P</th><td>Behind the mirror, virtual, upright and larger</td></tr></tbody></table>
    <p>A convex mirror always gives an upright, diminished virtual image of a real object. It gives a wide field of view in vehicle mirrors.</p>
    <p>In the new Cartesian sign convention, measure from the pole or optical centre. Take the direction of incoming light as positive. Heights above the axis are positive. The mirror formula is 1/f = 1/v + 1/u, and magnification m = −v/u.</p>
    <p><strong>Worked example.</strong> A concave mirror has f = −12 cm and u = −18 cm. Then 1/v = −1/12 + 1/18 = −1/36, so v = −36 cm. Magnification = −(−36)/(−18) = −2. The image is real, inverted and twice the object’s height.</p>
</section>

<section id="section-3">
    <h2>Refraction and refractive index</h2>
    <p>Refraction occurs because light travels at different speeds in different materials. It bends towards the normal on entering a medium in which it travels more slowly, and away from the normal when it speeds up. At normal incidence it changes speed while keeping its direction.</p>
    <p>Snell’s law gives n<sub>1</sub> sin i = n<sub>2</sub> sin r. The absolute refractive index n = c/v compares the speed c in vacuum with speed v in the medium. The ratio has no units.</p>
    <p>A ray entering a parallel-sided glass slab at an angle bends towards the normal. It bends away on leaving into air. The emergent ray is parallel to the incident ray but is shifted sideways. In a prism, the faces meet at an angle, so the two bends can leave a net change in direction.</p>
    <p><strong>Worked example.</strong> If light travels at 2.0 × 10<sup>8</sup> m/s in a medium, n = (3.0 × 10<sup>8</sup>)/(2.0 × 10<sup>8</sup>) = 1.5.</p>
</section>

<section id="section-4">
    <h2>Lenses, image formation and power</h2>
    <p>A <strong>convex lens</strong> converges parallel incident rays in air. A <strong>concave lens</strong> diverges them. For a thin lens diagram, a ray through the optical centre continues in a straight line. A parallel ray through a convex lens passes through the far focus. A parallel ray through a concave lens appears to come from the near focus.</p>
    <p>For a convex lens, an object beyond 2F gives a real, inverted, smaller image between F and 2F on the opposite side. At 2F the real image is the same size. Between F and 2F the real image is enlarged. At F the emergent rays are parallel. Inside F the image is virtual, upright and enlarged. A concave lens gives an upright, reduced virtual image for a real object.</p>
    <p>The lens formula is 1/f = 1/v − 1/u and magnification is v/u. Optical power P = 1/f where f is in metres. The unit is the dioptre (D). Converging lenses have positive power and diverging lenses have negative power in air.</p>
    <p><strong>Worked example.</strong> For f = +15 cm and u = −30 cm, 1/v = 1/15 − 1/30 = 1/30. Thus v = +30 cm and m = −1. The image is real and inverted. This lens has power 1/0.15 ≈ +6.7 D.</p>
</section>

<section id="section-5">
    <h2>Practice questions and answers</h2>
    <h3>1. Why should a shaving mirror be held close to the face?</h3><p>A concave mirror forms an upright, enlarged virtual image when the object is closer than its focus.</p>
    <h3>2. A lens has power −4 D. Find its focal length.</h3><p>f = 1/(−4) m = −0.25 m = −25 cm. It is a diverging lens.</p>
    <h3>3. Where does a converging lens of focal length 20 cm focus sunlight?</h3><p>At approximately 20 cm from the optical centre on the far side. Rays from the distant Sun are approximately parallel. Avoid looking at the Sun through a lens.</p>
    <h3>4. An object is 40 cm from a concave mirror with f = −20 cm. Find v.</h3><p>With u = −40 cm, 1/v = −1/20 + 1/40 = −1/40. Thus v = −40 cm, and the image is real and inverted.</p>
    <h3>5. Why does a glass slab shift a ray without changing its final direction?</h3><p>Its parallel faces produce opposite changes in direction when the ray moves from air to glass and back to air. The ray has travelled sideways inside the slab.</p><p class="source"><strong>Further reading</strong> · <a href="https://www.ncert.nic.in/textbook/pdf/jesc109.pdf">NCERT, Science, Chapter 9</a></p>
</section>

@endverbatim
