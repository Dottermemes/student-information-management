<form action="" method="">
  <h2>Create new Student</h2>

  <label for="name">Student Name:</label>
  <input 
    type="text" 
    id="name" 
    name="name" 
    value="{{ old('name') }}" 
    required
  >

  <label for="grade">Student Grade (0-100):</label>
  <input 
    type="number" 
    id="grade" 
    name="grade" 
    required
  >

  <!-- ninja Bio -->
  <label for="bio">Student Information:</label>
  <textarea
    rows="5"
    id="info" 
    name="info" 
    required
  ></textarea>

  <!-- select a dojo -->
  <label for="school_id">School:</label>
  <select id="school_id" school="dojo_id" required>
    <option value="" disabled selected>Select School</option>
    
  </select>

  <button type="submit" class="btn mt-4">Create Student</button>

  <!-- validation errors -->
  
</form>