<section class="contacts-list-table">
  <table>
    <thead>
      <tr>
        <th><input type="checkbox" /></th>
        <th>Name</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Contact Owner</th>
        <th>Company</th>
        <th>Last Activity</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td><input type="checkbox" /></td>
        <td>Brian Halligan</td>
        <td>bh@demo.com</td>
        <td>9876543210</td>
        <td>No owner</td>
        <td><a href="#">HubSpot</a></td>
        <td>Today 2:38 PM</td>
        <td>
          <button class="btn edit" onclick="openContactModal()"><i class="fas fa-edit"></i></button>
          <button class="btn delete"><i class="fas fa-trash"></i></button>
        </td>
      </tr>
      <tr>
        <td><input type="checkbox" /></td>
        <td>Brian Halligan</td>
        <td>bh@demo.com</td>
        <td>9876543210</td>
        <td>No owner</td>
        <td><a href="#">HubSpot</a></td>
        <td>Today 2:38 PM</td>
        <td>
          <button class="btn edit" onclick="openContactModal()"><i class="fas fa-edit"></i></button>
          <button class="btn delete"><i class="fas fa-trash"></i></button>
        </td>
      </tr>
    </tbody>
  </table>
  <div class="contacts-pagination">
    <button class="btn pagination-prev" disabled>Prev</button>
    <span>1</span>
    <button class="btn pagination-next">Next</button>
    <select>
      <option>25 per page</option>
      <option>50 per page</option>
      <option>100 per page</option>
    </select>
  </div>
</section>
