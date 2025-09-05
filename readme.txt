Quick tips for developers


/* --------------------------
Flatsome CSS variables based on colors from the customizer
----------------------------* /

--primary-color: #18f1ca;
--fs-color-primary: #18f1ca;
--fs-color-secondary: #ffffff;
--fs-color-success: #7a9c59;
--fs-color-alert: #b20000;
--fs-experimental-link-color: #797171;
--fs-experimental-link-color-hover: #18f1ca;


/* --------------------------
Default UI Kit markup
Just open new page/block and paste this as text into classic editor and then publish the page
----------------------------* /

[section label="Typography"]

[row]

[col span__sm="12"]

<h1>This is a UI kit starting from  typography section</h1>
<p>Lorem ipsum dolor sit amet, consectetuer adipiscing elit, sed diam nonummy nibh euismod tincidunt ut laoreet dolore magna aliquam erat volutpat.</p>
<h2>This is a simple headline</h2>
<p>Lorem ipsum dolor sit amet, consectetuer adipiscing elit, sed diam nonummy nibh euismod tincidunt ut laoreet dolore magna aliquam erat volutpat.</p>
<h3>This is a simple headline</h3>
<p>Lorem ipsum dolor sit amet, consectetuer adipiscing elit, sed diam nonummy nibh euismod tincidunt ut laoreet dolore magna aliquam erat volutpat.</p>
<p>And also the list:</p>
<ul>
<li>item 1</li>
<li>lorem dolor sit amet</li>
<li>consectetuer adipiscing elit, se</li>
</ul>
<p>And ordered list</p>
<ol>
<li>item 1</li>
<li>lorem dolor sit amet</li>
<li>consectetuer adipiscing elit, se</li>
</ol>
<h4>This is a simple headline</h4>
<p>Lorem ipsum dolor sit amet, consectetuer adipiscing elit, sed diam nonummy nibh euismod tincidunt ut laoreet dolore magna aliquam erat volutpat.</p>
<h5>This is a simple headline</h5>
<p>Lorem ipsum dolor sit amet, consectetuer adipiscing elit, sed diam nonummy nibh euismod tincidunt ut laoreet dolore magna aliquam erat volutpat.</p>
<h6>This is a simple headline</h6>
<p>Lorem ipsum dolor sit amet, consectetuer adipiscing elit, sed diam nonummy nibh euismod tincidunt ut laoreet dolore magna aliquam erat volutpat.</p>
<h3> </h3>
<h3> </h3>
<h3> </h3>


[/col]

[/row]

[/section]
[section label="Buttons"]

[row]

[col span__sm="12"]

<p>Buttons styles. We have primary and secondary. If we'll need more buttons - they should be added here</p>


[/col]
[col span="4" span__sm="12"]

[button text="default primary"]


[/col]
[col span="4" span__sm="12"]

[button text="outline primary" style="outline"]


[/col]
[col span="4" span__sm="12"]

[button text="simple primary" style="link"]


[/col]
[col span="4" span__sm="12"]

[button text="default secondary" color="secondary"]


[/col]
[col span="4" span__sm="12"]

[button text="outline secondary" color="secondary" style="outline"]


[/col]
[col span="4" span__sm="12"]

[button text="simple secondary" color="secondary" style="link"]


[/col]

[/row]

[/section]
[section label="Product cards"]

[row]

[col span__sm="12"]

<p>Product cards. Please add the cards from homepage/catalog here and style globally before any other styling elements</p>
<p>Possible options:</p>
<ul>
<li>Slider </li>
<li>Row</li>
<li>Grid</li>
<li>Masonry</li>
</ul>

[/col]
[col span__sm="12"]

[ux_products]


[/col]

[/row]

[/section]
[section label="Forms" padding="0px" margin="0px" class="top-catalog-menu"]

[row]

[col span__sm="12"]

<p>Form styles. Please add styles to following elements:</p>
<ul>
<li>Inputs</li>
<li>Submit buttons</li>
<li>Messages on success/fail, etc.</li>
<li>Checkbox</li>
<li>Textarea</li>
</ul>

[/col]
[col span="7" span__sm="12"]

[contact-form-7 id="1901"]


[/col]

[/row]

[/section]