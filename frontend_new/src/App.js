import React, { useState } from "react";
import axios from "axios";

function App() {
  const [form, setForm] = useState({
    email: "",
    first_name: "",
    last_name: "",
    password: "",
    university_name: "",
    gender: "",
    year_joined: ""
  });

  const [msg, setMsg] = useState("");

  const handleChange = (e) => {
    setForm({
      ...form,
      [e.target.name]: e.target.value
    });
  };

  const handleSubmit = async (e) => {
    e.preventDefault();

    try {
      const res = await axios.post(
        "http://localhost/backend/index.php/register",
        JSON.stringify(form), //
        {
          headers: {
            "Content-Type": "application/json"
          }
        }
      );

      setMsg(res.data.message || res.data.error);
    } catch (err) {
      console.error(err);
      setMsg("Error connecting to server");
    }
  };

  return (
    <div style={{ padding: "20px", maxWidth: "400px", margin: "auto" }}>
      <h2>Register User</h2>

      <form onSubmit={handleSubmit}>
        <input name="email" placeholder="Email" onChange={handleChange} required /><br />
        <input name="first_name" placeholder="First Name" onChange={handleChange} required /><br />
        <input name="last_name" placeholder="Last Name" onChange={handleChange} required /><br />
        <input name="password" type="password" placeholder="Password" onChange={handleChange} required /><br />
        <input name="university_name" placeholder="University" onChange={handleChange} required /><br />
        <input name="gender" placeholder="Gender" onChange={handleChange} required /><br />
        <input name="year_joined" type="number" placeholder="Year Joined" onChange={handleChange} required /><br />

        <button type="submit" style={{ marginTop: "10px" }}>
          Register
        </button>
      </form>

      <p>{msg}</p>
    </div>
  );
}

export default App;