import React from 'react'
import Dashboard from './components/dashboard/Dashboard'
import styles from "./styles/Style.module.css"
import SelectUser from './components/selectUser/SelectUser'

const Admin = () => {
  return (
    <div className={styles.gradient}>
      {/* Sidebar */}
      <Dashboard />

      {/* Content */}
      <div className={styles.adminContent}>
        <SelectUser />
      </div>
    </div>
  )
}

export default Admin
