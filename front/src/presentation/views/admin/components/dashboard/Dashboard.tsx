import React, { useState } from "react";
import styles from "./styles/Style.module.css";
import { MdAdminPanelSettings, MdLibraryBooks, MdClass, MdSchool, MdPerson, MdMeetingRoom, MdGroup } from "react-icons/md";

const dashboardItems = [
  { id: 1, icon: <MdLibraryBooks />, href: "/modules", title: "Создание модуля" },
  { id: 2, icon: <MdClass />, href: "/subjects", title: "Создание предмета" },
  { id: 3, icon: <MdSchool />, href: "/students", title: "Создать ученика" },
  { id: 4, icon: <MdPerson />, href: "/teachers", title: "Создать учителя" },
  { id: 5, icon: <MdMeetingRoom />, href: "/rooms", title: "Создать кабинет" },
  { id: 6, icon: <MdGroup />, href: "/groups", title: "Создать группу" },
];

interface DashboardProps {
  setSelectedSection: (id: number) => void;
  openErrorModal: () => void;
}

const Dashboard: React.FC<DashboardProps> = ({ setSelectedSection, openErrorModal }) => {
  const [activeButton, setActiveButton] = useState<number>(1);

  const handleButtonClick = (id: number) => {
    setSelectedSection(id);
    setActiveButton(id);
  };

  return (
    <div className={styles.dashboard_container}>
      <div className={styles.logo}>
        <MdAdminPanelSettings />
        <h4 >Админ панель</h4>
      </div>

      <div className={styles.dashboard_context}>
        {dashboardItems.map((item) => (
          <div key={item.id} className={styles.dashboard_item}>
            <button
              onClick={() => handleButtonClick(item.id)}
              className={activeButton === item.id ? styles.active : ""}
            >
              {item.icon} {item.title}
            </button>
          </div>
        ))}
      </div>
      <div className={styles.dashboard_help}>
        <div className={styles.dashboard_item_help}>
          <button className={styles.help} onClick={openErrorModal}>
            <span className={styles.icon}><MdLibraryBooks /></span>
            Сообщить об ошибке
          </button>
        </div>

        <div className={styles.dashboard_item_exit}>
          <button className={styles.exit}>
            <span className={styles.icon}><MdClass /></span>
            Выйти
          </button>
        </div>
      </div>
    </div>
  );
};

export default Dashboard;


