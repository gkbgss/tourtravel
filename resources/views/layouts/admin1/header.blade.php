 <header class="side-header navbar navbar-expand-lg ">
		  <div class="container-fluid">
			<a class="navbar-brand" href="{{ route('index') }}">
				<img src="{{asset( $contact->logo) }}" alt="/">
			</a>
			<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
			  <span class="navbar-toggler-icon"></span>
			</button>
			<div class="collapse navbar-collapse" id="navbarSupportedContent">
			  <ul class="navbar-nav me-auto mb-2 mb-lg-0">
				<li class="nav-item">
				  <a class="nav-link active" aria-current="page" href="{{ route('index') }}">Home</a>
				</li> <li class="nav-item">
				  <a class="nav-link" aria-current="page" href="{{ route('aboutus') }}">About us</a>
				</li>
				 <!-- <li class="nav-item">
				  <a class="nav-link" aria-current="page" href="#">Blog</a>
				</li> -->
				 <li class="nav-item">
				  <a class="nav-link" aria-current="page" href="{{ route('service') }}">Services</a>
				</li>
				 <!-- <li class="nav-item">
				  <a class="nav-link" aria-current="page" href="#">Pages</a>
				</li> -->
				 <li class="nav-item">
				  <a class="nav-link" aria-current="page" href="{{ route('contact') }}">Contact us</a>
				</li>
			  </ul>
			  <form class="d-flex" role="search">
				<a href="javascript:void(0);" class="bt">Get Started
					<svg width="40" height="39" viewBox="0 0 40 39" fill="none" xmlns="http://www.w3.org/2000/svg"
						xmlns:xlink="http://www.w3.org/1999/xlink">
						<rect y="0.277344" width="39.8689" height="38" fill="url(#pattern0_19243_475)" />
						<defs>
							<pattern id="pattern0_19243_475" patternContentUnits="objectBoundingBox" width="1" height="1">
								<use xlink:href="#image0_19243_475" transform="scale(0.015625 0.0163934)" />
							</pattern>
							<image id="image0_19243_475" width="64" height="61" preserveAspectRatio="none"
								xlink:href="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAEAAAAA9CAYAAAAd1W/BAAAACXBIWXMAACXVAAAl1QH32jhSAAAFFmlUWHRYTUw6Y29tLmFkb2JlLnhtcAAAAAAAPD94cGFja2V0IGJlZ2luPSLvu78iIGlkPSJXNU0wTXBDZWhpSHpyZVN6TlRjemtjOWQiPz4gPHg6eG1wbWV0YSB4bWxuczp4PSJhZG9iZTpuczptZXRhLyIgeDp4bXB0az0iQWRvYmUgWE1QIENvcmUgNi4wLWMwMDMgNzkuMTY0NTI3LCAyMDIwLzEwLzE1LTE3OjQ4OjMyICAgICAgICAiPiA8cmRmOlJERiB4bWxuczpyZGY9Imh0dHA6Ly93d3cudzMub3JnLzE5OTkvMDIvMjItcmRmLXN5bnRheC1ucyMiPiA8cmRmOkRlc2NyaXB0aW9uIHJkZjphYm91dD0iIiB4bWxuczp4bXA9Imh0dHA6Ly9ucy5hZG9iZS5jb20veGFwLzEuMC8iIHhtbG5zOmRjPSJodHRwOi8vcHVybC5vcmcvZGMvZWxlbWVudHMvMS4xLyIgeG1sbnM6cGhvdG9zaG9wPSJodHRwOi8vbnMuYWRvYmUuY29tL3Bob3Rvc2hvcC8xLjAvIiB4bWxuczp4bXBNTT0iaHR0cDovL25zLmFkb2JlLmNvbS94YXAvMS4wL21tLyIgeG1sbnM6c3RFdnQ9Imh0dHA6Ly9ucy5hZG9iZS5jb20veGFwLzEuMC9zVHlwZS9SZXNvdXJjZUV2ZW50IyIgeG1wOkNyZWF0b3JUb29sPSJBZG9iZSBQaG90b3Nob3AgMjIuMSAoV2luZG93cykiIHhtcDpDcmVhdGVEYXRlPSIyMDI1LTA2LTI0VDE3OjIxOjU0KzA1OjMwIiB4bXA6TW9kaWZ5RGF0ZT0iMjAyNS0wNi0yNFQxNzoyNDoxMSswNTozMCIgeG1wOk1ldGFkYXRhRGF0ZT0iMjAyNS0wNi0yNFQxNzoyNDoxMSswNTozMCIgZGM6Zm9ybWF0PSJpbWFnZS9wbmciIHBob3Rvc2hvcDpDb2xvck1vZGU9IjMiIHBob3Rvc2hvcDpJQ0NQcm9maWxlPSJzUkdCIElFQzYxOTY2LTIuMSIgeG1wTU06SW5zdGFuY2VJRD0ieG1wLmlpZDo5MGEwYzYxOS0xYzdlLTY0NDYtYTcwNy1iOTc3NWI0ODI4NzAiIHhtcE1NOkRvY3VtZW50SUQ9InhtcC5kaWQ6OTBhMGM2MTktMWM3ZS02NDQ2LWE3MDctYjk3NzViNDgyODcwIiB4bXBNTTpPcmlnaW5hbERvY3VtZW50SUQ9InhtcC5kaWQ6OTBhMGM2MTktMWM3ZS02NDQ2LWE3MDctYjk3NzViNDgyODcwIj4gPHhtcE1NOkhpc3Rvcnk+IDxyZGY6U2VxPiA8cmRmOmxpIHN0RXZ0OmFjdGlvbj0iY3JlYXRlZCIgc3RFdnQ6aW5zdGFuY2VJRD0ieG1wLmlpZDo5MGEwYzYxOS0xYzdlLTY0NDYtYTcwNy1iOTc3NWI0ODI4NzAiIHN0RXZ0OndoZW49IjIwMjUtMDYtMjRUMTc6MjE6NTQrMDU6MzAiIHN0RXZ0OnNvZnR3YXJlQWdlbnQ9IkFkb2JlIFBob3Rvc2hvcCAyMi4xIChXaW5kb3dzKSIvPiA8L3JkZjpTZXE+IDwveG1wTU06SGlzdG9yeT4gPC9yZGY6RGVzY3JpcHRpb24+IDwvcmRmOlJERj4gPC94OnhtcG1ldGE+IDw/eHBhY2tldCBlbmQ9InIiPz5yYB58AAACPElEQVRoge3ZS6tOURzH8c/jlo6TDCQTZeaSKGEmA28AE+UFOANeglKUF8FQkYG7obGclIEQUYTIZeB+3GoZ7HOi56zjOTl7nfWvZ/9qT35r1++/vu2113/t3UspGWYtqF1AbXUAahdQWx2A2gXUVgegdgG11QGoXUBtdQBqF1BbQw9gUe0C/tIq7OnzJnC6ZGgv0GlwB8b7vNdYXTJ06JdAJAA/M96y0qGRAHzMeKNYUTI0EoDn+JXx15UMjQTgBx5k/L0lQyMBgOsZb7+C23U0ABcy3lqMlQqM1AdAD3exsc9/h02avqBVRXsCEk5k/JW4hpG2A6MBgLOmd4SwDWe0DCHaEpjSZg2EpZmx25qd4VkbQRGfALiDwzOMbcV9HNVCpzibJ2AUi+ca9J86ZmYQNN3jVVzGY7zU9BPwFd8HBcwGwHnsG3RTQI3h5KCboi6BeVMHoHYBtTX0AKLvAsdx6B/jH3Bl8nqEV/58WJnVLiClFPU6mGbWp5TSkZTSyFxzonaCW3BTvhO8pdmWX7QRFPEdsBCn5Cd/Ebu0NHli/ReY0gFsz/g3Jse+tRkWbQn0cA8b+vy3mu8Bb9oOjLYEdpo+eZqDT+uTJx6A3JnjieadUETRAOzOeOfkP5e3okgAlmB9xr9UMjQSgDXyu9LDkqGRACzPeJ/xvmRoJAC588aX0qGRAFRRpE7wqel/gCZKh0brBOddQ78EOgC1C6itDkDtAmqrA1C7gNrqANQuoLY6ALULqK2hB/Ab5NQpJzedDIYAAAAASUVORK5CYII=" />
						</defs>
					</svg>
				</a>
			  </form>
			</div>
		  </div>
		</header>