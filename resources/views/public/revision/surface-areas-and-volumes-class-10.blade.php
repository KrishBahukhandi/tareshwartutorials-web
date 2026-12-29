@section('outline')
    <ol>
        <li><a href="#section-1">Formulas for common solids</a></li>
        <li><a href="#section-2">Surface area of a combined solid</a></li>
        <li><a href="#section-3">Volumes, cavities and capacity</a></li>
        <li><a href="#section-4">Practice and model answers</a></li>
    </ol>
@endsection
<details class="chapter-jump">
    <summary>In this chapter</summary>
    @yield('outline')
</details>

@verbatim
<section id="section-1">
    <h2>Formulas for common solids</h2>
    <table><thead><tr><th>Solid</th><th>Surface area reminders</th><th>Volume</th></tr></thead><tbody><tr><td>Cuboid</td><td>Total 2(lw + lh + wh)</td><td>lwh</td></tr><tr><td>Cube</td><td>Total 6a²</td><td>a³</td></tr><tr><td>Cylinder</td><td>Curved 2πrh, add πr² for each exposed end</td><td>πr²h</td></tr><tr><td>Cone</td><td>Curved πrs, with slant height s = √(r² + h²)</td><td>πr²h/3</td></tr><tr><td>Sphere</td><td>Total 4πr²</td><td>4πr³/3</td></tr><tr><td>Hemisphere</td><td>Curved 2πr², total 3πr² with its base</td><td>2πr³/3</td></tr></tbody></table><p>Use the perpendicular height h in volume and the slant height s in the curved area of a cone. If a measurement gives diameter, halve it to obtain r before substituting.</p>
</section>

<section id="section-2">
    <h2>Surface area of a combined solid</h2>
    <p>A model is formed by joining a cone of height 12 cm to a cylinder of height 10 cm along matching circular bases of radius 5 cm. The cone’s slant height is 13 cm. The joined faces are internal. The exposed pieces are the cone’s curved area 65π cm², the cylinder’s curved area 100π cm² and the cylinder’s bottom area 25π cm². The total surface area is 190π cm².</p><p class="takeaway"><strong>Check your list of faces.</strong> For an open container, include the surfaces actually painted or covered. Subtracting a solid can expose a new interior surface, such as the curved wall of a drilled hole.</p>
</section>

<section id="section-3">
    <h2>Volumes, cavities and capacity</h2>
    <p>For the cone-and-cylinder model, use the perpendicular heights to obtain 25π × 10 + 25π × 12/3 = 350π cm³. The volume is a sum because the two parts meet at a face and do not overlap in their interiors.</p><p>A cylindrical hole of radius 2 cm is drilled through the middle of a block measuring 12 cm by 10 cm by 8 cm, perpendicular to the 12 cm by 10 cm faces. The remaining volume is 960 − 32π cm³. The new surface area is the original area 592 cm², minus two circular openings 8π cm², plus the curved hole area 32π cm², giving (592 + 24π) cm².</p><p>Volume and capacity use cubic units. Since 1 cm³ = 1 mL and 1,000 mL = 1 L, a 2,500 cm³ container holds 2.5 L. Convert all measurements to a common unit before multiplying.</p>
</section>

<section id="section-4">
    <h2>Practice and model answers</h2>
    <ol><li>Find the curved area and volume of a hemisphere of radius 6 cm.</li><li>A cylinder of radius 3 cm and height 8 cm is capped by a matching hemisphere. Find the outside surface area including the bottom and the total volume.</li><li>A rectangular tank is 1.2 m long, 50 cm wide and 40 cm deep. What is its capacity in litres?</li></ol><p><strong>Answers.</strong> (1) Curved area = 72π cm², volume = 144π cm³. (2) Area = 48π + 18π + 9π = 75π cm². Volume = 72π + 18π = 90π cm³. (3) Convert 1.2 m to 120 cm. 120 × 50 × 40 = 240,000 cm³ = 240 L.</p><p class="source">Further reading: <a href="https://www.ncert.nic.in/textbook/pdf/jemh1ps.pdf">NCERT Class 10 Mathematics contents</a> · <a href="https://cbseacademic.nic.in/web_material/CurriculumMain27/SecPart1/Maths_SecP1X_2026-27.pdf">CBSE Class 10 Mathematics curriculum, 2026–27</a></p>
</section>

@endverbatim
