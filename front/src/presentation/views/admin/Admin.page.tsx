import React, { useState } from 'react';
import Dashboard from './components/dashboard/Dashboard';
import styles from './styles/Style.module.css';
import SelectUser from './components/selectUser/SelectUser';
import ErrorModal from './components/errorModal/ErrorModal';

const Admin = () => {
  const [selectedSection, setSelectedSection] = useState<number>(1);
  const [isErrorModalOpen, setIsErrorModalOpen] = useState(false);

  return (
    <div className={styles.gradient}>
      {/* Sidebar */}
      <Dashboard
        setSelectedSection={setSelectedSection}
        openErrorModal={() => setIsErrorModalOpen(true)}
      />

      {/* Content */}
      <div className={styles.adminContent}>
        <SelectUser selectedSection={selectedSection} />
      </div>

      {isErrorModalOpen && (
        <ErrorModal onClose={() => setIsErrorModalOpen(false)} />
      )}
    </div>
  );
};

export default Admin;

