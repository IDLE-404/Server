import React from 'react';
import styles from './styles/ErrorModal.module.css';

interface ErrorModalProps {
  onClose: () => void;
}

const ErrorModal: React.FC<ErrorModalProps> = ({ onClose }) => {
  return (
    <div className={styles.modalOverlay}>
      <div className={styles.modalContent}>
        <h2>Сообщить об ошибке</h2>
        <form>
          <div className={styles.formGroup}>
            <label htmlFor="error-description">Описание ошибки</label>
            <textarea id="error-description" rows={5}></textarea>
          </div>
          <div className={styles.formActions}>
            <button type="button" onClick={onClose} className={styles.cancelButton}>
              Отмена
            </button>
            <button type="submit" className={styles.submitButton}>
              Отправить
            </button>
          </div>
        </form>
      </div>
    </div>
  );
};

export default ErrorModal;
