import React from 'react';
import styles from './Styles/Style.module.css';

interface SelectUserProps {
  selectedSection: number;
}

const sectionTitles: { [key: number]: string } = {
  1: 'Создание модуля',
  2: 'Создание предмета',
  3: 'Создать ученика',
  4: 'Создать учителя',
  5: 'Создать кабинет',
  6: 'Создать группу',
};

const SelectUser: React.FC<SelectUserProps> = ({ selectedSection }) => {
  const renderSection = () => {
    switch (selectedSection) {
      case 1:
        return <div>Контент для создания модуля</div>;
      case 2:
        return <div>Контент для создания предмета</div>;
      case 3:
        return <div>Контент для создания ученика</div>;
      case 4:
        return <div>Контент для создания учителя</div>;
      case 5:
        return <div>Контент для создания кабинета</div>;
      case 6:
        return <div>Контент для создания группы</div>;
      default:
        return <div>Выберите секцию</div>;
    }
  };

  return (
    <div className={styles.container}>
      <div className={styles.selectUser_title}>
        {sectionTitles[selectedSection] || 'Выберите секцию'}
      </div>

      <div>
        {renderSection()}
      </div>
    </div>
  );
};

export default SelectUser;
